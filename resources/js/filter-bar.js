/**
 * Register the Blade filter bar's menu and selection state with Alpine.
 *
 * @param {import('alpinejs').Alpine} Alpine
 */
export function registerFilterBar(Alpine) {
    Alpine.data('filterBar', (config) => ({
        componentId: config.componentId,
        filters: config.filters,
        search: config.query,
        resultSummary: config.resultSummary,
        extraControlNames: config.extraControlNames ?? [],
        applied: Object.fromEntries(config.filters.map((filter) => [filter.id, [...filter.selected]])),
        draft: Object.fromEntries(config.filters.map((filter) => [filter.id, [...filter.selected]])),
        open: null,
        moreOpen: false,
        optionSearch: '',
        highlighted: 0,

        get hasActive() {
            return this.search.length > 0
                || this.filters.some((filter) => this.applied[filter.id].length > 0)
                || this.extraControlNames.some((name) => {
                    const control = this.$refs.form.elements.namedItem(name);

                    return control instanceof HTMLInputElement && control.value !== '';
                });
        },

        get hasAvailableOptionalFilters() {
            return this.filters.some((filter) => filter.optional && this.applied[filter.id].length === 0);
        },

        availableOptionalFilters() {
            return this.filters.filter((filter) => filter.optional && this.applied[filter.id].length === 0);
        },

        selectedLabel(filter) {
            return filter.options
                .filter((option) => this.applied[filter.id].includes(option.value))
                .map((option) => option.label)
                .join(', ');
        },

        visibleOptions(filter) {
            const query = this.optionSearch.trim().toLowerCase();

            return query
                ? filter.options.filter((option) => option.label.toLowerCase().includes(query))
                : filter.options;
        },

        openMenu(id) {
            if (this.open === id) {
                this.closeMenu();

                return;
            }

            this.open = id;
            this.moreOpen = false;
            this.draft[id] = [...this.applied[id]];
            this.optionSearch = '';
            this.highlighted = 0;
            this.$nextTick(() => {
                const input = this.$el.querySelector('[data-filter-panel]:not([style*="display: none"]) [data-filter-search]');
                input?.focus();
                input?.select();
            });
        },

        closeMenu(restoreFocus = true) {
            if (!this.open && !this.moreOpen) {
                return;
            }

            const id = this.open;
            this.open = null;
            this.moreOpen = false;
            this.optionSearch = '';
            this.$nextTick(() => {
                if (restoreFocus && id) {
                    this.$el.querySelector(`[data-filter-trigger="${id}"]`)?.focus();
                }
            });
        },

        toggleOption(id, value) {
            const selected = this.draft[id];
            this.draft[id] = selected.includes(value)
                ? selected.filter((item) => item !== value)
                : [...selected, value];
        },

        clearDraft(id) {
            this.draft[id] = [];
        },

        handleEscape() {
            if (this.optionSearch) {
                this.optionSearch = '';
                this.highlighted = 0;

                return;
            }

            this.closeMenu();
        },

        moveHighlight(direction, filter) {
            const options = this.visibleOptions(filter);
            if (!options.length) {
                return;
            }

            this.highlighted = Math.max(0, Math.min(options.length - 1, this.highlighted + direction));
        },

        setHighlight(index) {
            const filter = this.filters.find((item) => item.id === this.open);
            this.highlighted = filter ? Math.min(index, this.visibleOptions(filter).length - 1) : 0;
        },

        applyFilter(id) {
            this.applied[id] = [...this.draft[id]];
            this.open = null;
            this.optionSearch = '';
            this.$nextTick(() => this.submit());
        },

        removeFilter(id) {
            this.applied[id] = [];
            this.draft[id] = [];
            this.$nextTick(() => this.submit());
        },

        clearAll() {
            this.search = '';
            this.filters.forEach((filter) => {
                this.applied[filter.id] = [];
                this.draft[filter.id] = [];
            });
            this.extraControlNames.forEach((name) => {
                const control = this.$refs.form.elements.namedItem(name);

                if (control instanceof HTMLInputElement) {
                    control.value = '';
                }
            });
            this.$nextTick(() => this.submit());
        },

        clearSearch() {
            if (!this.search) {
                return;
            }

            this.search = '';
            this.$nextTick(() => this.submit());
        },

        submit() {
            this.$refs.form.requestSubmit();
        },

        trapFocus(event) {
            if (!window.matchMedia('(max-width: 767px)').matches) {
                return;
            }

            const panel = event.currentTarget;
            const focusable = [...panel.querySelectorAll('button:not([disabled]), input:not([disabled])')]
                .filter((element) => element.offsetParent !== null);
            const first = focusable[0];
            const last = focusable.at(-1);

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last?.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first?.focus();
            }
        },
    }));
}
