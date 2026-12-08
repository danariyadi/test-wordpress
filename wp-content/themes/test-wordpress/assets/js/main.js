document.addEventListener('DOMContentLoaded', () => {
    const revealObserver = 'IntersectionObserver' in window
        ? new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.1 }
        )
        : null;
    const observeRevealItems = (root = document) => {
        const revealItems = root.querySelectorAll('.reveal-on-scroll:not(.is-revealed)');
        if (revealObserver) {
            revealItems.forEach((item) => revealObserver.observe(item));
        } else {
            revealItems.forEach((item) => item.classList.add('is-revealed'));
        }
    };

    // 1. Sticky Header saat scroll
    const header = document.getElementById('masthead');
    const backToTop = document.getElementById('back-to-top');

    window.addEventListener('scroll', () => {
        const y = window.scrollY;
        if (header) {
            header.classList.toggle('is-scrolled', y > 40);
        }
        if (backToTop) {
            backToTop.classList.toggle('is-visible', y > 350);
        }
    });

    if (backToTop) {
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 2. Mobile Navigation Drawer
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileDrawer = document.getElementById('mobile-drawer');
    const mobileClose = document.getElementById('mobile-drawer-close');
    const mobileBackdrop = document.getElementById('mobile-drawer-backdrop');
    const mobileSubmenuToggle = document.querySelector('.mobile-nav-toggle');
    const mobileSubmenu = document.getElementById('mobile-training-submenu');

    const toggleDrawer = (open) => {
        if (!mobileDrawer || !mobileToggle) return;
        mobileDrawer.classList.toggle('is-open', open);
        mobileDrawer.setAttribute('aria-hidden', String(!open));
        mobileToggle.setAttribute('aria-expanded', String(open));
        document.body.style.overflow = open ? 'hidden' : '';
    };

    if (mobileToggle) mobileToggle.addEventListener('click', () => toggleDrawer(true));
    if (mobileClose) mobileClose.addEventListener('click', () => toggleDrawer(false));
    if (mobileBackdrop) mobileBackdrop.addEventListener('click', () => toggleDrawer(false));
    if (mobileSubmenuToggle && mobileSubmenu) {
        mobileSubmenuToggle.addEventListener('click', () => {
            const isExpanded = mobileSubmenuToggle.getAttribute('aria-expanded') === 'true';
            mobileSubmenuToggle.setAttribute('aria-expanded', String(!isExpanded));
            mobileSubmenu.hidden = isExpanded;
        });
    }

    // 3. Search Overlay
    const openSearch = document.getElementById('open-search-overlay');
    const searchOverlay = document.getElementById('search-overlay');
    const closeSearch = document.getElementById('close-search-overlay');
    const searchBackdrop = document.getElementById('close-search-backdrop');
    const searchInput = document.getElementById('overlay-search-input');

    const toggleSearch = (open) => {
        if (!searchOverlay || !openSearch) return;
        searchOverlay.classList.toggle('is-open', open);
        searchOverlay.setAttribute('aria-hidden', String(!open));
        openSearch.setAttribute('aria-expanded', String(open));
        if (open && searchInput) {
            setTimeout(() => searchInput.focus(), 100);
        }
    };

    if (openSearch) openSearch.addEventListener('click', () => toggleSearch(true));
    if (closeSearch) closeSearch.addEventListener('click', () => toggleSearch(false));
    if (searchBackdrop) searchBackdrop.addEventListener('click', () => toggleSearch(false));

    const catalogSearchInput = document.querySelector('.catalog-search-input');
    const catalogSearchClear = document.querySelector('.catalog-search-clear');

    if (catalogSearchInput && catalogSearchClear) {
        const updateCatalogSearchClear = () => {
            catalogSearchClear.hidden = catalogSearchInput.value.trim() === '';
        };

        catalogSearchInput.addEventListener('input', updateCatalogSearchClear);
        catalogSearchClear.addEventListener('click', () => {
            catalogSearchInput.value = '';
            updateCatalogSearchClear();
            catalogSearchInput.focus();
        });
        updateCatalogSearchClear();
    }

    const catalogFilterForm = document.querySelector('.catalog-filter-form');

    if (catalogFilterForm) {
        const catalogSubmitButton = catalogFilterForm.querySelector('.catalog-search-btn');
        const catalogFilterStatus = catalogFilterForm.querySelector('.catalog-filter-status');
        const catalogLoadingModal = document.getElementById('catalog-loading-modal');
        const catalogLoadingDialog = catalogLoadingModal
            ? catalogLoadingModal.querySelector('[role="dialog"]')
            : null;
        let catalogRequestPending = false;
        let previousFocus = null;
        let previousBodyOverflow = '';

        const toggleCatalogLoading = (open) => {
            if (!catalogLoadingModal) return;

            catalogLoadingModal.classList.toggle('is-open', open);
            catalogLoadingModal.setAttribute('aria-hidden', String(!open));
            if (open) {
                previousFocus = document.activeElement;
                previousBodyOverflow = document.body.style.overflow;
                document.body.style.overflow = 'hidden';
                if (catalogLoadingDialog) catalogLoadingDialog.focus();
            } else {
                document.body.style.overflow = previousBodyOverflow;
                if (previousFocus instanceof HTMLElement && previousFocus.isConnected) {
                    previousFocus.focus({ preventScroll: true });
                }
                previousFocus = null;
            }
        };

        const loadCatalogResults = async (url, updateHistory) => {
            if (catalogRequestPending) return;

            catalogRequestPending = true;
            catalogFilterForm.setAttribute('aria-busy', 'true');
            if (catalogSubmitButton) catalogSubmitButton.disabled = true;
            if (catalogFilterStatus) catalogFilterStatus.hidden = true;
            toggleCatalogLoading(true);

            try {
                const response = await fetch(url.href, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    cache: 'no-store'
                });
                if (!response.ok) {
                    throw new Error(`Catalog request failed with status ${response.status}`);
                }

                const responseDocument = new DOMParser().parseFromString(await response.text(), 'text/html');
                const nextSections = responseDocument.querySelectorAll('#primary .catalog-section');
                const filterSection = document.querySelector('.catalog-filter-section');
                if (!nextSections.length || !filterSection) {
                    throw new Error('Catalog sections were not found in the response');
                }

                document.querySelectorAll('#primary .catalog-section').forEach((section) => section.remove());
                let insertionPoint = filterSection;
                nextSections.forEach((section) => {
                    insertionPoint.insertAdjacentElement('afterend', section);
                    observeRevealItems(section);
                    insertionPoint = section;
                });

                if (updateHistory) {
                    window.history.pushState({ catalogFilters: true }, '', url);
                }
                if (catalogFilterStatus) catalogFilterStatus.hidden = true;

                const firstResultSection = document.querySelector('#primary .catalog-section');
                if (firstResultSection) {
                    firstResultSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            } catch (error) {
                console.error('Unable to update catalog results.', error);
                if (catalogFilterStatus) {
                    catalogFilterStatus.hidden = false;
                    catalogFilterStatus.textContent = 'Hasil gagal dimuat. Silakan coba lagi.';
                }
            } finally {
                catalogRequestPending = false;
                catalogFilterForm.removeAttribute('aria-busy');
                if (catalogSubmitButton) catalogSubmitButton.disabled = false;
                toggleCatalogLoading(false);
            }
        };

        catalogFilterForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const url = new URL(catalogFilterForm.action, window.location.href);
            url.search = new URLSearchParams(new FormData(catalogFilterForm)).toString();
            loadCatalogResults(url, true);
        });

        catalogFilterForm.querySelectorAll('select[name]').forEach((select) => {
            select.addEventListener('change', () => catalogFilterForm.requestSubmit());
        });

        window.addEventListener('popstate', () => {
            const query = new URLSearchParams(window.location.search);
            Array.from(catalogFilterForm.elements).forEach((control) => {
                if (control.name) {
                    control.value = query.get(control.name) || '';
                }
            });
            if (catalogSearchInput && catalogSearchClear) {
                catalogSearchClear.hidden = catalogSearchInput.value.trim() === '';
            }
            loadCatalogResults(new URL(window.location.href), false);
        });
    }

    // Tutup drawer / search dengan tombol Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            toggleDrawer(false);
            toggleSearch(false);
        }
    });

    // 4. Accordion Kurikulum (Design 1.2)
    document.querySelectorAll('.accordion-card__header').forEach((btn) => {
        btn.addEventListener('click', () => {
            const card = btn.closest('.accordion-card');
            if (!card) return;
            const isOpen = card.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', String(isOpen));
        });
    });

    // 5. Tab Anchor Active State (Design 1.2)
    const tabLinks = document.querySelectorAll('.detail-tab-link');
    tabLinks.forEach((link) => {
        link.addEventListener('click', () => {
            tabLinks.forEach((l) => l.classList.remove('is-active'));
            link.classList.add('is-active');
        });
    });
    // 6. Scroll Reveal Observer
    observeRevealItems();
});