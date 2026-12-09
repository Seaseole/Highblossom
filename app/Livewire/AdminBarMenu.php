<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Support\AdminBarFit;
use App\Support\AdminMenu;
use App\Support\AdminSidebar;
use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * The admin bar's own navigation, in top mode.
 *
 * The bar's two ends are persisted Blade — the shell is not re-rendered by a
 * `wire:navigate`, and everything either of them prints is a browser preference or a label
 * map the store can recompute. The navigation is the one part of that row with something
 * to say: which of its branches fit in the width the browser is actually looking at, and
 * what is waiting behind the ones that do not. Those answers used to be worked out in the
 * browser by measuring every branch, and the row paid for it with a reflow pass over a
 * submenu list printed twice, on every resize and every navigation.
 *
 * So this island is the server's half of the bar. It is rendered outside the persisted
 * regions — a component inside `@persist` never receives an update — and it does no
 * measuring of its own: the browser reports how wide the row is, and `AdminBarFit`
 * answers which branches stand in it. One round trip per breakpoint change replaces the
 * continuous measurement, and every submenu is printed exactly once, in exactly one of the
 * two places it can be.
 *
 * Everything interactive stays in the browser. Opening a branch is Alpine's, because a
 * menu that waits on a request to open is a menu nobody clicks twice; what the server owns
 * is where each branch is drawn and what it says about the work waiting inside it.
 */
final class AdminBarMenu extends Component
{
    /**
     * The session slot the browser's measurement of this row is kept in.
     *
     * The measurement is the browser's, but the split it produces is painted by the
     * server, and the first paint after a full page load is a real paint — the bar is on
     every admin screen. Without it the row would render unplanned on every reload and
     * settle a round trip later, which is the flicker this whole change is trying to
     * remove. The signature guards the entry: a different account, or a different set of
     * branches, is a different measurement and starts again.
     */
    public const SESSION_KEY = 'adminBarMeasure';

    /**
     * The width the row has to hand, as the browser last measured it. Zero means never
     * measured, which is the unplanned state — see `planned()`.
     */
    public int $room = 0;

    /**
     * Each branch's natural width, in declaration order, as the browser measured it.
     *
     * Only ever measured while every branch is in the row: a branch waiting in the overflow
     * panel is not in the document, so its width cannot be read. An empty list is not a
     * measurement of zero — it is the browser saying it has nothing to measure, and the
     * previous measurement stands.
     *
     * @var array<int, int>
     */
    public array $widths = [];

    /**
     * The measurement this session already holds, if it describes the same navigation.
     */
    public function mount(): void
    {
        $stored = session()->get(self::SESSION_KEY);

        if (! is_array($stored) || ($stored['signature'] ?? null) !== $this->signature()) {
            return;
        }

        $widths = array_values(array_map(
            fn (mixed $width): int => (int) $width,
            (array) ($stored['widths'] ?? []),
        ));

        if ($widths === [] || (int) ($stored['room'] ?? 0) <= 0) {
            return;
        }

        $this->widths = $widths;
        $this->room = (int) $stored['room'];
    }

    /**
     * Draw the branches this account may open, split by the width the row has.
     *
     * The view model is the rail's own, so the navigation is still declared exactly once:
     * `AdminMenu::groups()` writes the entries, `AdminMenu::visible()` applies the
     * abilities, and `AdminSidebar::render()` resolves the paths, the badge counts and
     * which row owns this page. This is the second place those rows are printed, never a
     * second menu to keep in step.
     */
    public function render(): View
    {
        $groups = AdminSidebar::render(request());
        $fit = $this->planned() ? AdminBarFit::split($this->widths, $this->room) : count($groups);

        return view('livewire.admin-bar-menu', [
            'visible' => array_slice($groups, 0, $fit, preserve_keys: true),
            'overflow' => array_slice($groups, $fit, null, preserve_keys: true),
            'total' => count($groups),
        ]);
    }

    /**
     * What the browser measured: the row's width, and the branches' while it can read them.
     *
     * A report that carries no widths is a resize of a row that already has its overflow
     * panel, so it updates the budget and leaves the measurement alone. Either way the
     * answer is written to the session, because the next full page load is the first paint
     * this island ever gets and it should not have to say so.
     *
     * @param array<int, int> $widths every branch's natural width, empty when unreadable
     */
    public function report(int $room, array $widths = []): void
    {
        $this->room = $room;

        if ($widths !== []) {
            $this->widths = array_values(array_map(
                fn (mixed $width): int => (int) $width,
                $widths,
            ));
        }

        /* The browser is the only writer, and it writes numbers it read off the DOM — but
           they still arrive over HTTP, on an action any signed-in account may call. */
        $this->validate([
            'room' => ['required', 'integer', 'min:1', 'max:10000'],
            'widths' => ['present', 'array', 'max:24'],
            'widths.*' => ['integer', 'min:1', 'max:4000'],
        ]);

        session()->put(self::SESSION_KEY, [
            'signature' => $this->signature(),
            'widths' => $this->widths,
            'room' => $this->room,
        ]);
    }

    /**
     * Whether this render can answer the split question at all.
     *
     * Unplanned is not an error: it is the first paint before the browser has said
     * anything, and the honest rendering of it is every branch in the row, which is what a
     * browser without the script gets too.
     */
    private function planned(): bool
    {
        return $this->widths !== [] && $this->room > 0 && count($this->widths) === $this->branchCount();
    }

    /**
     * How many branches this account may open right now.
     */
    private function branchCount(): int
    {
        return count(AdminMenu::visible());
    }

    /**
     * The navigation this measurement describes, as one word.
     *
     * The set of branches is a function of the account's abilities, so a measurement taken
     * under one set is a lie under another: two fewer groups measured wide would leave a
     * stored width array one entry short, and the split would answer for a row this person
     * is not looking at.
     */
    private function signature(): string
    {
        return implode('|', array_column(AdminMenu::visible(), 'label'));
    }
}
