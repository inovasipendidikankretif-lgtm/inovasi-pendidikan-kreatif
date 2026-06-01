/**
 * Dark Mode Toggle for Inovasi Pendidikan Kreatif Theme
 */

(function() {
    'use strict';

    const darkModeToggle = document.querySelector('.dark-mode-toggle');
    const body = document.body;
    const icon = darkModeToggle?.querySelector('i');

    // Check for saved dark mode preference
    const darkMode = localStorage.getItem('dark-mode');

    // Enable dark mode if previously set
    if (darkMode === 'enabled') {
        enableDarkMode();
    }

    // Dark mode toggle event
    darkModeToggle?.addEventListener('click', () => {
        const darkMode = localStorage.getItem('dark-mode');
        
        if (darkMode !== 'enabled') {
            enableDarkMode();
        } else {
            disableDarkMode();
        }
    });

    /**
     * Enable Dark Mode
     */
    function enableDarkMode() {
        body.classList.add('dark-mode');
        updateIcon('sun');
        localStorage.setItem('dark-mode', 'enabled');
        
        // Dispatch custom event
        document.dispatchEvent(new CustomEvent('darkModeEnabled'));
    }

    /**
     * Disable Dark Mode
     */
    function disableDarkMode() {
        body.classList.remove('dark-mode');
        updateIcon('moon');
        localStorage.setItem('dark-mode', 'disabled');
        
        // Dispatch custom event
        document.dispatchEvent(new CustomEvent('darkModeDisabled'));
    }

    /**
     * Update Icon
     */
    function updateIcon(type) {
        if (!icon) return;
        
        if (type === 'sun') {
            icon.classList.remove('fa-moon');
            icon.classList.add('fa-sun');
        } else {
            icon.classList.remove('fa-sun');
            icon.classList.add('fa-moon');
        }
    }

    /**
     * Listen for system dark mode preference changes
     */
    if (window.matchMedia) {
        const darkModeQuery = window.matchMedia('(prefers-color-scheme: dark)');
        
        darkModeQuery.addEventListener('change', (e) => {
            const darkMode = localStorage.getItem('dark-mode');
            
            // Only auto-switch if user hasn't set a preference
            if (!darkMode) {
                if (e.matches) {
                    enableDarkMode();
                } else {
                    disableDarkMode();
                }
            }
        });
    }

})();