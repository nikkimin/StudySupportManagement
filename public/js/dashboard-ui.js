/**
 * EnglishDoAn - Shared Dashboard & UI Helper Utilities
 * Consolidates common UI functions across layouts and views.
 */

(function(window) {
    'use strict';

    /**
     * Escape special HTML characters to prevent XSS injection.
     */
    window.escapeHtml = function(text) {
        if (text === null || text === undefined) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    };

    /**
     * Toggle password field visibility and icon.
     */
    window.togglePw = function(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        if (!input) return;
        const show  = input.type === 'password';
        input.type = show ? 'text' : 'password';
        if (icon) {
            icon.textContent = show ? 'visibility_off' : 'visibility';
        }
        input.focus();
    };

    /**
     * Switch Bootstrap tab programmatically.
     */
    window.switchTab = function(tabId) {
        const tabEl = document.getElementById(tabId);
        if (tabEl && window.bootstrap && window.bootstrap.Tab) {
            window.bootstrap.Tab.getInstance(tabEl)?.show() || new window.bootstrap.Tab(tabEl).show();
        }
    };

    /**
     * Toggle Bento Action Drawer in dashboard views.
     */
    window.toggleBentoActionDrawer = function(targetPaneId, pillBtn) {
        const drawer = document.getElementById('bentoActionDrawer');
        if (!drawer) return;

        const isOpen = drawer.classList.contains('show');
        const isCurrentActive = pillBtn && pillBtn.classList.contains('active');

        document.querySelectorAll('.bento-action-pill').forEach(p => p.classList.remove('active'));

        if (isOpen && isCurrentActive) {
            window.closeBentoDrawer();
            return;
        }

        if (pillBtn) pillBtn.classList.add('active');

        drawer.querySelectorAll('.drawer-pane').forEach(pane => {
            pane.classList.add('d-none');
        });

        const targetPane = document.getElementById(targetPaneId);
        if (targetPane) {
            targetPane.classList.remove('d-none');
        }

        const headerTitle = document.getElementById('bentoDrawerHeading');
        if (headerTitle && pillBtn) {
            headerTitle.textContent = pillBtn.innerText.replace(/[↓→]/g, '').trim();
        }

        if (!isOpen) {
            drawer.classList.remove('collapse');
            drawer.classList.add('show');
        }
        drawer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    };

    /**
     * Close Bento Action Drawer.
     */
    window.closeBentoDrawer = function() {
        const drawer = document.getElementById('bentoActionDrawer');
        if (!drawer) return;
        drawer.classList.remove('show');
        drawer.classList.add('collapse');
        document.querySelectorAll('.bento-action-pill').forEach(p => p.classList.remove('active'));
    };

    /**
     * Toggle View Mode between Content & Settings for documents/news editor.
     */
    window.toggleDocViewMode = function(contentModeId = 'mode_content', contentSecId = 'section_content', settingsSecId = 'section_settings') {
        const modeContent = document.getElementById(contentModeId);
        const secContent = document.getElementById(contentSecId);
        const secSettings = document.getElementById(settingsSecId);
        if (!secContent || !secSettings) return;
        if (modeContent && modeContent.checked) {
            secContent.classList.remove('d-none');
            secSettings.classList.add('d-none');
        } else {
            secContent.classList.add('d-none');
            secSettings.classList.remove('d-none');
        }
    };
    window.toggleViewMode = window.toggleDocViewMode;

    /**
     * Reusable client-side pagination renderer for Bootstrap pagination navs.
     */
    window.renderClientPagination = function(options) {
        const navEl = options.navEl;
        const currentPage = options.currentPage;
        const totalPages = options.totalPages;
        const onPageChange = options.onPageChange;

        if (!navEl) return;
        navEl.replaceChildren();
        if (totalPages <= 1) return;

        const addPageBtn = function(p) {
            const li = document.createElement('li');
            const isActive = (p === currentPage);
            li.className = `page-item ${isActive ? 'active' : ''}`;
            const pageBtn = document.createElement('button');
            pageBtn.type = 'button';
            pageBtn.className = `page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center ${isActive ? 'text-white' : 'bg-white shadow-xs text-outline'}`;
            pageBtn.style.cssText = `width:32px;height:32px;${isActive ? 'background-color:var(--primary);' : ''}`;
            pageBtn.textContent = String(p);
            li.appendChild(pageBtn);
            li.onclick = () => { onPageChange(p); };
            navEl.appendChild(li);
        };

        const addEllipsis = function() {
            const li = document.createElement('li');
            li.className = 'page-item disabled';
            const span = document.createElement('span');
            span.className = 'page-link border-0 bg-transparent text-outline';
            span.style.cssText = 'width:32px;height:32px;';
            span.textContent = '…';
            li.appendChild(span);
            navEl.appendChild(li);
        };

        // Prev
        const prevLi = document.createElement('li');
        prevLi.className = `page-item ${currentPage <= 1 ? 'disabled' : ''}`;
        const prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        prevBtn.className = 'page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center';
        prevBtn.style.cssText = 'width:32px;height:32px;';
        const prevIcon = document.createElement('span');
        prevIcon.className = 'material-symbols-outlined fs-6';
        prevIcon.textContent = 'chevron_left';
        prevBtn.appendChild(prevIcon);
        prevLi.appendChild(prevBtn);
        if (currentPage > 1) {
            prevLi.onclick = () => { onPageChange(currentPage - 1); };
        }
        navEl.appendChild(prevLi);

        // Page buttons
        const start = Math.max(1, currentPage - 2);
        const end = Math.min(totalPages, currentPage + 2);

        if (start > 1) {
            addPageBtn(1);
            if (start > 2) addEllipsis();
        }

        for (let p = start; p <= end; p++) {
            addPageBtn(p);
        }

        if (end < totalPages) {
            if (end < totalPages - 1) addEllipsis();
            addPageBtn(totalPages);
        }

        // Next
        const nextLi = document.createElement('li');
        nextLi.className = `page-item ${currentPage >= totalPages ? 'disabled' : ''}`;
        const nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        nextBtn.className = 'page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center';
        nextBtn.style.cssText = 'width:32px;height:32px;';
        const nextIcon = document.createElement('span');
        nextIcon.className = 'material-symbols-outlined fs-6';
        nextIcon.textContent = 'chevron_right';
        nextBtn.appendChild(nextIcon);
        nextLi.appendChild(nextBtn);
        if (currentPage < totalPages) {
            nextLi.onclick = () => { onPageChange(currentPage + 1); };
        }
        navEl.appendChild(nextLi);
    };

})(window);
