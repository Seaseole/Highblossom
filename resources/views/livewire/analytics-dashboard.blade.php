<div class="hb-dash">
    @php
        $overview = $this->overview;
        $previous = $this->previous;
        $plot = $this->plot;
        $outcome = $this->outcome;
        $sources = $this->sources;
        $devices = $this->devices;
        $topPages = $this->topPages;
        $days = $this->days();

        // A difference only becomes a finding when both windows exist. Zero
        // against zero is "no change"; zero against something is "new", not an
        // infinite percentage.
        $delta = static function (int $now, int $before): array {
            if ($before === 0) {
                return $now === 0
                    ? ['label' => __('admin-analytics.no_change'), 'trend' => 'flat']
                    : ['label' => __('admin-analytics.new'), 'trend' => 'up'];
            }

            $diff = $now - $before;

            return [
                'label' => $diff === 0 ? __('admin-analytics.no_change') : sprintf('%+d', $diff),
                'trend' => $diff > 0 ? 'up' : ($diff < 0 ? 'down' : 'flat'),
            ];
        };

        $readout = [
            [
                'label' => __('admin-analytics.visitors'),
                'value' => number_format($overview['unique_visitors']),
                'delta' => $delta($overview['unique_visitors'], $previous['unique_visitors']),
                'note' => null,
            ],
            [
                'label' => __('admin-analytics.views'),
                'value' => number_format($overview['views']),
                'delta' => $delta($overview['views'], $previous['views']),
                'note' => null,
            ],
            [
                'label' => __('admin-analytics.sessions'),
                'value' => number_format($overview['sessions']),
                'delta' => $delta($overview['sessions'], $previous['sessions']),
                'note' => null,
            ],
            [
                'label' => __('admin-analytics.bounce'),
                'value' => $overview['bounce_rate'].'%',
                // A rate carries its own two absolutes instead of a delta: the
                // direction of a bounce is not a good thing to colour green.
                'delta' => null,
                'note' => __('admin-analytics.bounce_note', [
                    'bounces' => number_format($overview['bounces']),
                    'sessions' => number_format($overview['sessions']),
                ]),
            ],
        ];

        $sourceTotal = array_sum($sources);
        $deviceTotal = array_sum($devices);
    @endphp

    {{-- ============================================================
         MASTHEAD. The range control sits with the title because the
         range is what every number below is a number *about*. The old
         header was a Tailwind h1 over two naked date fields that
         silently did nothing.
         ============================================================ --}}
    <header class="hb-mast">
        <div class="hb-mast-text">
            <h1 class="hb-h1">{{ __('admin-analytics.title') }}</h1>
            <p class="hb-dayline">
                <span>{{ $this->rangeLabel }}</span>
                <span class="hb-sep" aria-hidden="true">·</span>
                <span class="hb-num">{{ $days }}</span>
                <span class="hb-muted">{{ __('admin-analytics.days') }}</span>
                <span class="hb-sep" aria-hidden="true">·</span>
                <span class="hb-muted">{{ __('admin-analytics.public_only') }}</span>
            </p>
        </div>

        <div class="hb-period">
            <div class="hb-presets" role="group" aria-label="{{ __('admin-analytics.range_label') }}">
                @foreach ([7, 30, 90] as $window)
                    <button
                        type="button"
                        wire:click="setRange('{{ $window }}')"
                        @class(['hb-preset', 'is-on' => $preset === (string) $window])
                        aria-pressed="{{ $preset === (string) $window ? 'true' : 'false' }}"
                    >{{ __('admin-analytics.preset_days', ['count' => $window]) }}</button>
                @endforeach
            </div>

            <form class="hb-period-exact" wire:submit="applyRange">
                <label class="hb-label" for="analytics-from">{{ __('admin-analytics.from') }}</label>
                <input
                    id="analytics-from"
                    class="hb-input hb-input--mono"
                    type="date"
                    wire:model="from"
                    max="{{ $to }}"
                />
                <label class="hb-label" for="analytics-to">{{ __('admin-analytics.to') }}</label>
                <input
                    id="analytics-to"
                    class="hb-input hb-input--mono"
                    type="date"
                    wire:model="to"
                />
                {{-- Deferred, with one button: a range is a pair, and a pair that
                     queries on every keystroke asks the server for windows the
                     reader never meant to ask for. Enter applies it too. --}}
                <button type="submit" class="hb-period-apply">{{ __('admin-analytics.apply') }}</button>
            </form>
        </div>
    </header>

    @unless ($this->hasTraffic)
        {{-- One honest band instead of six empty panels: the old page drew four
             zeroed stat cards, an axis-less line at the baseline and four
             "no data" boxes, which is a lot of furniture around an absence. --}}
        <section class="hb-band" aria-labelledby="empty-title">
            <div class="hb-head">
                <div class="hb-head-text">
                    <h2 class="hb-h2" id="empty-title">{{ __('admin-analytics.empty_title') }}</h2>
                    <p class="hb-hint">{{ __('admin-analytics.empty_body') }}</p>
                </div>
            </div>
            <p class="hb-empty">{{ __('admin-analytics.empty_but_work') }}</p>
        </section>
    @else
        {{-- ============================================================
             THE READOUT. Four figures on one line, divided by hairlines
             — the same figure grid the quote pipeline uses, because a
             number about this shop should look the same wherever it is
             printed. Not four rounded cards: a card is a container with
             nothing to say about the number inside it.
             ============================================================ --}}
        <section class="hb-band" aria-labelledby="readout-title">
            <div class="hb-head">
                <div class="hb-head-text">
                    <h2 class="hb-h2" id="readout-title">{{ __('admin-analytics.measured') }}</h2>
                    <p class="hb-hint">{{ __('admin-analytics.measured_hint', ['count' => $days]) }}</p>
                </div>
            </div>

            <ul class="hb-figures hb-figures--readout" aria-label="{{ __('admin-analytics.measured') }}">
                @foreach ($readout as $figure)
                    <li class="hb-figure-item">
                        <div class="hb-figure">
                            <span class="hb-figure-value hb-num">{{ $figure['value'] }}</span>
                            <span class="hb-muted">{{ $figure['label'] }}</span>
                            @if ($figure['delta'] !== null)
                                <span class="hb-figure-delta hb-num hb-trend--{{ $figure['delta']['trend'] }}">
                                    {{ $figure['delta']['label'] }}
                                </span>
                            @elseif ($figure['note'] !== null)
                                <span class="hb-figure-delta hb-num">{{ $figure['note'] }}</span>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="hb-plot">
                <div class="hb-subhead-row">
                    <p class="hb-subhead">{{ __('admin-analytics.views_per_day') }}</p>
                    @if ($plot['peak_label'] !== null)
                        <p class="hb-rail-counts">
                            <span class="hb-muted">{{ __('admin-analytics.busiest') }}</span>
                            <span>{{ $plot['peak_label'] }}</span>
                            <span class="hb-sep" aria-hidden="true">·</span>
                            <span class="hb-num">{{ $plot['peak'] }}</span>
                            <span class="hb-muted">{{ __('admin-analytics.views_word') }}</span>
                        </p>
                    @endif
                </div>

                <ul class="hb-bars hb-bars--dense" aria-hidden="true">
                    @foreach ($plot['days'] as $day)
                        <li class="hb-bar" style="--h: {{ $day['position'] }}%">
                            <span class="hb-bar-fill"></span>
                            @if ($day['is_peak'])
                                <span class="hb-bar-value hb-num">{{ $day['value'] }}</span>
                            @endif
                            @if ($day['tick'])
                                <span class="hb-bar-foot">{{ $day['label'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>

                {{-- The readout above already states the total; the line under the
                     plot says what the shape of it is, and drops the quiet-day
                     count when there is nothing quiet to report. --}}
                @php $quietDays = collect($plot['days'])->where('value', 0)->count(); @endphp
                <p class="hb-arrivals-meta">
                    <span class="hb-num">{{ $days > 0 ? round($plot['total'] / $days) : 0 }}</span>
                    <span class="hb-muted">{{ __('admin-analytics.a_day') }}</span>
                    @if ($quietDays > 0)
                        <span class="hb-sep" aria-hidden="true">·</span>
                        <span class="hb-num">{{ $quietDays }}</span>
                        <span class="hb-muted">{{ __('admin-analytics.quiet_days') }}</span>
                    @endif
                </p>
            </div>
        </section>
    @endunless

    {{-- ============================================================
         THE OUTCOME. The question the owner actually asks: did any of
         it turn into work. Two counts and one rate, with the days that
         produced them listed underneath.
         ============================================================ --}}
    <section class="hb-band" aria-labelledby="outcome-title">
        <div class="hb-head">
            <div class="hb-head-text">
                <h2 class="hb-h2" id="outcome-title">{{ __('admin-analytics.outcome') }}</h2>
                <p class="hb-hint">{{ __('admin-analytics.outcome_hint') }}</p>
            </div>
        </div>

        <div class="hb-outcome">
            <div class="hb-outcome-cell">
                <p class="hb-label">{{ __('admin-analytics.quotes') }}</p>
                <p class="hb-outcome-value hb-num">{{ $outcome['quotes'] }}</p>
            </div>
            <div class="hb-outcome-cell">
                <p class="hb-label">{{ __('admin-analytics.bookings') }}</p>
                <p class="hb-outcome-value hb-num">{{ $outcome['bookings'] }}</p>
            </div>
            <div class="hb-outcome-cell">
                <p class="hb-label">{{ __('admin-analytics.per_hundred') }}</p>
                <p class="hb-outcome-value hb-num">
                    {{ $outcome['per_hundred'] === null ? '—' : $outcome['per_hundred'] }}
                </p>
                <p class="hb-muted hb-outcome-note">{{ __('admin-analytics.per_hundred_note') }}</p>
            </div>
        </div>

        @if ($outcome['days']->isNotEmpty())
            <div class="hb-outcome-days">
                <p class="hb-subhead">{{ __('admin-analytics.outcome_days') }}</p>
                <table class="hb-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('admin-analytics.date') }}</th>
                            <th scope="col" class="is-num">{{ __('admin-analytics.quotes') }}</th>
                            <th scope="col" class="is-num">{{ __('admin-analytics.bookings') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($outcome['days'] as $day)
                            <tr wire:key="outcome-{{ $day['date'] }}">
                                <td class="hb-num">{{ \Illuminate\Support\Carbon::parse($day['date'])->format('D j M') }}</td>
                                <td class="is-num hb-num">{{ $day['quotes'] }}</td>
                                <td class="is-num hb-num">{{ $day['bookings'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="hb-empty">{{ __('admin-analytics.no_outcome') }}</p>
        @endif
    </section>

    @if ($this->hasTraffic)
        <div class="hb-pair">
        {{-- ============================================================
             WHAT THEY READ. Ranked rows with the share of the period
             drawn under each, which is the same language the desk uses
             for what the shop fits and who fitted it.
             ============================================================ --}}
        <section class="hb-band" aria-labelledby="pages-title">
            <div class="hb-head">
                <div class="hb-head-text">
                    <h2 class="hb-h2" id="pages-title">{{ __('admin-analytics.pages') }}</h2>
                    <p class="hb-hint">{{ __('admin-analytics.pages_hint') }}</p>
                </div>
            </div>

            @forelse ($topPages as $row)
                @php $share = $overview['views'] > 0 ? round($row['views'] / $overview['views'] * 100) : 0; @endphp
                <div class="hb-dist" wire:key="page-{{ md5($row['path']) }}">
                    <p class="hb-dist-head">
                        <a
                            class="hb-link hb-dist-path"
                            href="{{ url($row['path']) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="{{ $row['path'] }}"
                        >{{ $row['path'] }}</a>
                        <span class="hb-dist-figures">
                            <span class="hb-num">{{ number_format($row['views']) }}</span>
                            <span class="hb-muted">{{ $share }}%</span>
                            <span class="hb-sep" aria-hidden="true">·</span>
                            <span class="hb-muted">{{ number_format($row['unique_visitors']) }} {{ __('admin-analytics.visitors_word') }}</span>
                            @if ($row['bounce_rate'] > 0)
                                <span class="hb-sep" aria-hidden="true">·</span>
                                <span class="hb-muted">{{ round($row['bounce_rate']) }}% {{ __('admin-analytics.left_here') }}</span>
                            @endif
                        </span>
                    </p>
                    <div class="hb-dist-track" aria-hidden="true" style="--w: {{ $share }}%">
                        <span class="hb-dist-fill"></span>
                    </div>
                </div>
            @empty
                <p class="hb-empty">{{ __('admin-analytics.no_pages') }}</p>
            @endforelse
        </section>

        <div class="hb-stack-panels">
            {{-- Channels and devices are two cuts of the same visit, so they
                 share a column instead of each taking a panel of their own. --}}
            <section class="hb-band" aria-labelledby="sources-title">
                <div class="hb-head">
                    <div class="hb-head-text">
                        <h2 class="hb-h2" id="sources-title">{{ __('admin-analytics.sources') }}</h2>
                        <p class="hb-hint">{{ __('admin-analytics.sources_hint') }}</p>
                    </div>
                </div>

                @forelse ($sources as $label => $count)
                    @php $share = $sourceTotal > 0 ? round($count / $sourceTotal * 100) : 0; @endphp
                    <div class="hb-dist" wire:key="source-{{ md5($label) }}">
                        <p class="hb-dist-head">
                            <span>{{ $label }}</span>
                            <span class="hb-dist-figures">
                                <span class="hb-num">{{ number_format($count) }}</span>
                                <span class="hb-muted">{{ $share }}%</span>
                            </span>
                        </p>
                        <div class="hb-dist-track" aria-hidden="true" style="--w: {{ $share }}%">
                            <span class="hb-dist-fill"></span>
                        </div>
                    </div>
                @empty
                    <p class="hb-empty">{{ __('admin-analytics.no_sources') }}</p>
                @endforelse
            </section>

            <section class="hb-band" aria-labelledby="devices-title">
                <div class="hb-head">
                    <div class="hb-head-text">
                        <h2 class="hb-h2" id="devices-title">{{ __('admin-analytics.devices') }}</h2>
                        <p class="hb-hint">{{ __('admin-analytics.devices_hint') }}</p>
                    </div>
                </div>

                @forelse ($devices as $label => $count)
                    @php $share = $deviceTotal > 0 ? round($count / $deviceTotal * 100) : 0; @endphp
                    <div class="hb-dist" wire:key="device-{{ md5($label) }}">
                        <p class="hb-dist-head">
                            <span>{{ $label }}</span>
                            <span class="hb-dist-figures">
                                <span class="hb-num">{{ number_format($count) }}</span>
                                <span class="hb-muted">{{ $share }}%</span>
                            </span>
                        </p>
                        <div class="hb-dist-track" aria-hidden="true" style="--w: {{ $share }}%">
                            <span class="hb-dist-fill"></span>
                        </div>
                    </div>
                @empty
                    <p class="hb-empty">{{ __('admin-analytics.no_devices') }}</p>
                @endforelse
            </section>
        </div>
        </div>
    @endif

    <footer class="hb-colophon">
        <p>
            <span class="hb-muted">{{ __('admin-analytics.measured_at') }}</span>
            <time class="hb-num" datetime="{{ now()->toIso8601String() }}">{{ now()->format('H:i') }}</time>
            <span class="hb-sep" aria-hidden="true">·</span>
            <span class="hb-muted">{{ config('app.timezone') }}</span>
        </p>
        <p class="hb-muted">
            {{ __('admin-analytics.sources_line', [
                'sources' => implode(', ', [
                    __('admin-analytics.source_daily'),
                    __('admin-analytics.source_quotes'),
                    __('admin-analytics.source_bookings'),
                ]),
            ]) }}
        </p>
        <p class="hb-muted">{{ __('admin-analytics.not_cached') }}</p>
    </footer>
</div>
