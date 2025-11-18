// Tax Mapping Searchbar Functionality (Vanilla JavaScript - No React/useEffect)

(function () {
    'use strict';

    // Configuration
    const config = {
        baseUrl: window.BASE_URL || '/',
        apiUrl: (window.BASE_URL ? (window.BASE_URL.replace(/\/+$/, '/') + 'tax-mapping/') : '/tax-mapping/'),
        debounceDelay: 300, // milliseconds
        minQueryLength: 2
    };

    // State
    let searchDebounceTimer = null;
    let currentResults = [];
    let selectedResultIndex = -1;

    // DOM Elements
    const elements = {
        searchContainer: null,
        searchInput: null,
        clearSearchBtn: null,
        toggleFiltersBtn: null,
        filtersContainer: null,
        filterBarangay: null,
        filterPropertyType: null,
        filterPaymentStatus: null,
        filterLandUse: null,
        filterMinArea: null,
        filterMaxArea: null,
        filterMinValue: null,
        filterMaxValue: null,
        clearFiltersBtn: null,
        searchBtn: null,
        searchResultsSection: null,
        searchResults: null,
        resultsCount: null
    };

    // Initialize searchbar
    function init() {
        // Get DOM elements
        elements.searchContainer = document.querySelector('.header-searchbar');
        elements.searchInput = document.getElementById('searchInput');
        elements.clearSearchBtn = document.getElementById('clearSearchBtn');
        elements.toggleFiltersBtn = document.getElementById('toggleFiltersBtn');
        elements.filtersContainer = document.getElementById('filtersContainer');
        elements.filterBarangay = document.getElementById('filterBarangay');
        elements.filterPropertyType = document.getElementById('filterPropertyType');
        elements.filterPaymentStatus = document.getElementById('filterPaymentStatus');
        elements.filterLandUse = document.getElementById('filterLandUse');
        elements.filterMinArea = document.getElementById('filterMinArea');
        elements.filterMaxArea = document.getElementById('filterMaxArea');
        elements.filterMinValue = document.getElementById('filterMinValue');
        elements.filterMaxValue = document.getElementById('filterMaxValue');
        elements.clearFiltersBtn = document.getElementById('clearFiltersBtn');
        elements.searchBtn = document.getElementById('searchBtn');
        elements.searchResultsSection = document.getElementById('searchResultsSection');
        elements.searchResults = document.getElementById('searchResults');
        elements.resultsCount = document.getElementById('resultsCount');

        // Check if elements exist
        if (!elements.searchContainer) {
            console.warn('Searchbar container not found');
            return;
        }

        // Attach event listeners
        attachEventListeners();

        console.log('Tax mapping searchbar initialized');
    }

    // Attach event listeners
    function attachEventListeners() {
        // Search input with debouncing
        if (elements.searchInput) {
            elements.searchInput.addEventListener('input', handleSearchInput);
            elements.searchInput.addEventListener('keydown', handleSearchKeydown);
            elements.searchInput.addEventListener('focus', showResultsIfAvailable);
        }

        // Clear search button
        if (elements.clearSearchBtn) {
            elements.clearSearchBtn.addEventListener('click', clearSearch);
        }

        // Toggle filters dropdown
        if (elements.toggleFiltersBtn) {
            elements.toggleFiltersBtn.addEventListener('click', toggleFilters);
        }

        // Clear filters button
        if (elements.clearFiltersBtn) {
            elements.clearFiltersBtn.addEventListener('click', clearFilters);
        }

        // Search button
        if (elements.searchBtn) {
            elements.searchBtn.addEventListener('click', performSearch);
        }

        // Click outside to close dropdowns
        document.addEventListener('click', handleClickOutside);
    }

    // Toggle filters dropdown
    function toggleFilters(e) {
        if (e) e.stopPropagation();
        if (!elements.filtersContainer || !elements.toggleFiltersBtn) return;
        
        const isHidden = elements.filtersContainer.style.display === 'none' || 
                        elements.filtersContainer.style.display === '';
        
        // Hide results if showing
        if (elements.searchResultsSection && elements.searchResultsSection.style.display !== 'none') {
            elements.searchResultsSection.style.display = 'none';
        }
        
        // Toggle filters dropdown
        elements.filtersContainer.style.display = isHidden ? 'block' : 'none';
        
        // Update button state (optional - button only has icon now)
        const btn = elements.toggleFiltersBtn;
        if (isHidden) {
            btn.classList.add('active');
            btn.setAttribute('aria-expanded', 'true');
        } else {
            btn.classList.remove('active');
            btn.setAttribute('aria-expanded', 'false');
        }
    }

    // Handle search input
    function handleSearchInput(e) {
        const query = e.target.value.trim();
        
        // Clear results if query is too short
        if (query.length < config.minQueryLength && !hasActiveFilters()) {
            clearResults();
            return;
        }

        // Debounce search
        debounceSearch();
    }

    // Handle keyboard navigation in search input
    function handleSearchKeydown(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            performSearch();
        } else if (e.key === 'Escape') {
            clearSearch();
        } else if (e.key === 'ArrowDown' && currentResults.length > 0) {
            e.preventDefault();
            navigateResults(1);
        } else if (e.key === 'ArrowUp' && currentResults.length > 0) {
            e.preventDefault();
            navigateResults(-1);
        }
    }

    // Navigate search results with keyboard
    function navigateResults(direction) {
        selectedResultIndex += direction;
        if (selectedResultIndex < 0) {
            selectedResultIndex = currentResults.length - 1;
        } else if (selectedResultIndex >= currentResults.length) {
            selectedResultIndex = 0;
        }
        highlightResult(selectedResultIndex);
    }

    // Highlight result item
    function highlightResult(index) {
        const items = elements.searchResults.querySelectorAll('.result-item');
        items.forEach((item, i) => {
            item.classList.toggle('selected', i === index);
        });
    }

    // Show results if available
    function showResultsIfAvailable() {
        if (currentResults.length > 0) {
            elements.searchResultsSection.style.display = 'block';
        }
    }

    // Debounce search function
    function debounceSearch() {
        clearTimeout(searchDebounceTimer);
        searchDebounceTimer = setTimeout(() => {
            // Auto-search on input change (optional - can be disabled)
            // performSearch();
        }, config.debounceDelay);
    }

    // Perform search
    async function performSearch() {
        const query = elements.searchInput ? elements.searchInput.value.trim() : '';
        const filters = getFilters();

        // Validate: must have query or at least one filter
        if (query.length < config.minQueryLength && !hasActiveFilters(filters)) {
            showMessage('Please provide a search query or at least one filter', 'warning');
            return;
        }

        // Show loading state
        setLoadingState(true);

        try {
            // Build query parameters
            const params = new URLSearchParams();
            if (query) {
                params.append('query', query);
            }
            Object.keys(filters).forEach(key => {
                if (filters[key] !== null && filters[key] !== '') {
                    params.append(key, filters[key]);
                }
            });

            // Make API call
            const url = config.apiUrl + 'search?' + params.toString();
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.success) {
                displayResults(data.results || []);
                currentResults = data.results || [];
                selectedResultIndex = -1;
                
                // Update results count
                if (elements.resultsCount) {
                    elements.resultsCount.textContent = data.total || 0;
                }
            } else {
                showMessage(data.message || 'Search failed', 'error');
                clearResults();
            }
        } catch (error) {
            console.error('Search error:', error);
            showMessage('An error occurred while searching. Please try again.', 'error');
            clearResults();
        } finally {
            setLoadingState(false);
        }
    }

    // Get filter values
    function getFilters() {
        return {
            barangay: elements.filterBarangay ? elements.filterBarangay.value : null,
            property_type: elements.filterPropertyType ? elements.filterPropertyType.value : null,
            payment_status: elements.filterPaymentStatus ? elements.filterPaymentStatus.value : null,
            land_use: elements.filterLandUse ? elements.filterLandUse.value : null,
            min_area: elements.filterMinArea ? (elements.filterMinArea.value || null) : null,
            max_area: elements.filterMaxArea ? (elements.filterMaxArea.value || null) : null,
            min_value: elements.filterMinValue ? (elements.filterMinValue.value || null) : null,
            max_value: elements.filterMaxValue ? (elements.filterMaxValue.value || null) : null
        };
    }

    // Check if any filters are active
    function hasActiveFilters(filters) {
        if (!filters) {
            filters = getFilters();
        }
        return Object.values(filters).some(value => value !== null && value !== '');
    }

    // Display search results
    function displayResults(results) {
        if (!elements.searchResults || !elements.searchResultsSection) return;

        // Hide filters dropdown if open
        if (elements.filtersContainer && elements.filtersContainer.style.display !== 'none') {
            elements.filtersContainer.style.display = 'none';
            if (elements.toggleFiltersBtn) {
                elements.toggleFiltersBtn.classList.remove('active');
                elements.toggleFiltersBtn.setAttribute('aria-expanded', 'false');
            }
        }

        if (results.length === 0) {
            elements.searchResults.innerHTML = `
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <p>No results found</p>
                </div>
            `;
            elements.searchResultsSection.style.display = 'block';
            return;
        }

        let html = '';
        results.forEach((result, index) => {
            const type = result.type || 'parcel';
            const typeLabel = type === 'parcel' ? 'Parcel' : 'Barangay';
            const badgeClass = type === 'parcel' ? 'parcel' : 'barangay';

            html += `
                <div class="result-item" data-index="${index}" data-type="${type}" data-id="${result.id}">
                    <div class="result-item-header">
                        <h6 class="result-item-title">${escapeHtml(result.title || result.pin || 'N/A')}</h6>
                        <span class="result-item-badge ${badgeClass}">${typeLabel}</span>
                    </div>
                    <p class="result-item-subtitle">${escapeHtml(result.subtitle || result.owner_name || '')}</p>
                    <p class="result-item-description">${escapeHtml(result.description || '')}</p>
                    ${type === 'parcel' ? getParcelMeta(result) : ''}
                </div>
            `;
        });

        elements.searchResults.innerHTML = html;
        elements.searchResultsSection.style.display = 'block';

        // Attach click handlers to result items
        const resultItems = elements.searchResults.querySelectorAll('.result-item');
        resultItems.forEach((item, index) => {
            item.addEventListener('click', () => handleResultClick(results[index]));
        });
    }

    // Get parcel metadata HTML
    function getParcelMeta(result) {
        const meta = [];
        
        if (result.barangay) {
            meta.push(`<span class="result-item-meta-item"><i class="fas fa-map-marker-alt"></i>${escapeHtml(result.barangay)}</span>`);
        }
        if (result.property_type) {
            meta.push(`<span class="result-item-meta-item"><i class="fas fa-home"></i>${escapeHtml(result.property_type)}</span>`);
        }
        if (result.area_sqm) {
            meta.push(`<span class="result-item-meta-item"><i class="fas fa-ruler"></i>${formatNumber(result.area_sqm)} sqm</span>`);
        }
        if (result.assessed_value) {
            meta.push(`<span class="result-item-meta-item"><i class="fas fa-dollar-sign"></i>₱${formatNumber(result.assessed_value)}</span>`);
        }
        if (result.payment_status) {
            const statusClass = result.payment_status === 'paid' ? 'text-success' : 
                               result.payment_status === 'delinquent' ? 'text-danger' : 'text-warning';
            meta.push(`<span class="result-item-meta-item ${statusClass}"><i class="fas fa-credit-card"></i>${escapeHtml(result.payment_status)}</span>`);
        }

        return meta.length > 0 ? `<div class="result-item-meta">${meta.join('')}</div>` : '';
    }

    // Handle result item click
    function handleResultClick(result) {
        if (!result) return;

        if (result.type === 'parcel' && result.geometry) {
            // Zoom to parcel on map
            zoomToParcel(result);
        } else if (result.type === 'barangay' && result.coordinates) {
            // Zoom to barangay
            zoomToBarangay(result);
        }

        // Highlight selected result
        const resultItems = elements.searchResults.querySelectorAll('.result-item');
        resultItems.forEach(item => {
            if (parseInt(item.dataset.index) === currentResults.indexOf(result)) {
                item.classList.add('selected');
            } else {
                item.classList.remove('selected');
            }
        });
    }

    // Zoom to parcel on map
    function zoomToParcel(result) {
        if (!result.geometry || !window.TaxMapping || !window.TaxMapping.map) {
            console.warn('Map or geometry not available');
            return;
        }

        try {
            const geometry = result.geometry;
            
            // Handle different geometry types
            if (geometry.type === 'Polygon' && geometry.coordinates && geometry.coordinates[0]) {
                const coords = geometry.coordinates[0];
                
                // Convert GeoJSON coordinates [lng, lat] to LatLng array
                const latlngs = coords.map(coord => [coord[1], coord[0]]); // Leaflet uses [lat, lng]
                
                // Get bounds
                const bounds = latlngs.reduce((bounds, coord) => {
                    return bounds.extend(coord);
                }, L.latLngBounds(latlngs[0], latlngs[0]));
                
                // Fit map to bounds with padding
                window.TaxMapping.map.fitBounds(bounds, { padding: [50, 50] });
                
                // Optionally highlight the parcel
                highlightParcelOnMap(result);
            }
        } catch (error) {
            console.error('Error zooming to parcel:', error);
        }
    }

    // Zoom to barangay
    function zoomToBarangay(result) {
        if (!result.coordinates || !window.TaxMapping || !window.TaxMapping.map) {
            console.warn('Map or coordinates not available');
            return;
        }

        try {
            const coords = result.coordinates;
            if (Array.isArray(coords) && coords.length > 0) {
                const latlngs = coords.map(coord => [coord[0], coord[1]]); // [lat, lng]
                const bounds = L.latLngBounds(latlngs);
                window.TaxMapping.map.fitBounds(bounds, { padding: [50, 50] });
            }
        } catch (error) {
            console.error('Error zooming to barangay:', error);
        }
    }

    // Highlight parcel on map (optional - can be enhanced)
    function highlightParcelOnMap(result) {
        // This can be enhanced to show a marker or highlight the parcel boundary
        // For now, just zooming is sufficient
        console.log('Highlighting parcel:', result.id);
    }

    // Clear search
    function clearSearch() {
        if (elements.searchInput) {
            elements.searchInput.value = '';
        }
        clearResults();
        if (elements.searchInput) {
            elements.searchInput.focus();
        }
    }

    // Clear filters
    function clearFilters() {
        if (elements.filterBarangay) elements.filterBarangay.value = '';
        if (elements.filterPropertyType) elements.filterPropertyType.value = '';
        if (elements.filterPaymentStatus) elements.filterPaymentStatus.value = '';
        if (elements.filterLandUse) elements.filterLandUse.value = '';
        if (elements.filterMinArea) elements.filterMinArea.value = '';
        if (elements.filterMaxArea) elements.filterMaxArea.value = '';
        if (elements.filterMinValue) elements.filterMinValue.value = '';
        if (elements.filterMaxValue) elements.filterMaxValue.value = '';
    }

    // Clear results
    function clearResults() {
        if (elements.searchResults) {
            elements.searchResults.innerHTML = '';
        }
        if (elements.searchResultsSection) {
            elements.searchResultsSection.style.display = 'none';
        }
        if (elements.resultsCount) {
            elements.resultsCount.textContent = '0';
        }
        currentResults = [];
        selectedResultIndex = -1;
    }

    // Set loading state
    function setLoadingState(loading) {
        if (!elements.searchBtn) return;

        if (loading) {
            elements.searchBtn.disabled = true;
            elements.searchBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Searching...';
            
            if (elements.searchResults) {
                elements.searchResults.innerHTML = `
                    <div class="search-loading">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Searching...</p>
                    </div>
                `;
            }
        } else {
            elements.searchBtn.disabled = false;
            elements.searchBtn.innerHTML = '<i class="fas fa-search me-2"></i>Search';
        }
    }

    // Show message
    function showMessage(message, type) {
        // Simple alert for now - can be enhanced with toast notifications
        console.log(`[${type.toUpperCase()}] ${message}`);
        alert(message);
    }

    // Handle click outside
    function handleClickOutside(e) {
        if (!elements.searchContainer) return;

        // Check if click is outside search container
        const clickedInsideSearch = elements.searchContainer.contains(e.target);
        
        if (!clickedInsideSearch) {
            // Close filters dropdown if open
            if (elements.filtersContainer && 
                elements.filtersContainer.style.display !== 'none' &&
                elements.filtersContainer.style.display !== '') {
                elements.filtersContainer.style.display = 'none';
                if (elements.toggleFiltersBtn) {
                    elements.toggleFiltersBtn.classList.remove('active');
                    elements.toggleFiltersBtn.setAttribute('aria-expanded', 'false');
                }
            }
            
            // Close results dropdown if open (optional - uncomment to enable)
            // if (elements.searchResultsSection && 
            //     elements.searchResultsSection.style.display !== 'none') {
            //     elements.searchResultsSection.style.display = 'none';
            // }
        }
    }

    // Utility functions
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function formatNumber(num) {
        if (!num) return '0';
        return parseFloat(num).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Expose public API
    window.TaxMappingSearch = {
        performSearch: performSearch,
        clearSearch: clearSearch,
        clearFilters: clearFilters
    };

})();

