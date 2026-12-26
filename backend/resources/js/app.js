import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const loadingPaginationContainers = new WeakSet();

async function loadPaginatedTable(container, url, updateHistory) {
    if (loadingPaginationContainers.has(container)) {
        return;
    }

    loadingPaginationContainers.add(container);
    container.setAttribute('aria-busy', 'true');
    const errorMessage = container.querySelector('[data-pagination-error]');
    if (errorMessage) {
        errorMessage.hidden = true;
    }

    try {
        const response = await fetch(url, {
            headers: {
                Accept: 'text/html',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) {
            throw new Error(`Pagination request failed with status ${response.status}.`);
        }

        const document = new DOMParser().parseFromString(await response.text(), 'text/html');
        const replacement = document.getElementById(container.id);
        if (!replacement) {
            throw new Error(`The paginated table "${container.id}" was not found in the response.`);
        }

        const scrollPosition = window.scrollY;
        container.replaceWith(replacement);
        replacement.setAttribute('aria-busy', 'false');
        window.scrollTo(0, scrollPosition);

        if (updateHistory) {
            window.history.pushState(
                { ajaxPaginationContainerId: container.id },
                '',
                url,
            );
        }
    } catch (error) {
        console.error('Could not update the paginated table:', error);
        container.setAttribute('aria-busy', 'false');
        if (errorMessage) {
            errorMessage.hidden = false;
            errorMessage.textContent = 'Could not load this page. Please try again.';
        }
    } finally {
        loadingPaginationContainers.delete(container);
    }
}

const paginationContainer = document.querySelector('[data-ajax-pagination-container]');
if (paginationContainer) {
    window.history.replaceState(
        {
            ...(window.history.state || {}),
            ajaxPaginationContainerId: paginationContainer.id,
        },
        '',
        window.location.href,
    );
}

document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const link = event.target.closest('a[data-ajax-pagination-link]');
    if (
        !link
        || event.defaultPrevented
        || event.button !== 0
        || event.metaKey
        || event.ctrlKey
        || event.shiftKey
        || event.altKey
    ) {
        return;
    }

    const container = link.closest('[data-ajax-pagination-container]');
    if (!container) {
        return;
    }

    event.preventDefault();
    void loadPaginatedTable(container, link.href, true);
});

window.addEventListener('popstate', (event) => {
    const containerId = event.state?.ajaxPaginationContainerId;
    const container = containerId
        ? document.getElementById(containerId)
        : null;

    if (container) {
        void loadPaginatedTable(container, window.location.href, false);
    }
});
