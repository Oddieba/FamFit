(function () {
    const settingsStorageKey = 'famfit-settings';
    const root = document.documentElement;

    function setDarkMode(enabled) {
        root.classList.toggle('theme-dark', enabled);
        root.classList.toggle('dark', enabled);

        if (document.body) {
            document.body.classList.toggle('dark', enabled);
        }

        const themeColor = document.querySelector('meta[name="theme-color"]');
        if (themeColor) {
            themeColor.setAttribute('content', enabled ? '#0f172a' : '#F5F7FB');
        }
    }

    function readDarkMode(value) {
        if (value === null) {
            setDarkMode(root.classList.contains('theme-dark'));
            return;
        }

        try {
            const settings = JSON.parse(value);
            setDarkMode(Boolean(settings && settings.darkMode === true));
        } catch (error) {
            console.warn('No se pudo leer la preferencia de tema guardada.');
        }
    }

    window.setFamfitDarkMode = setDarkMode;
    window.saveFamfitDarkMode = function (enabled) {
        try {
            const saved = localStorage.getItem(settingsStorageKey);
            const settings = saved ? JSON.parse(saved) : {};

            if (!settings || typeof settings !== 'object' || Array.isArray(settings)) {
                throw new Error('Las preferencias guardadas no tienen un formato válido.');
            }

            settings.darkMode = Boolean(enabled);
            localStorage.setItem(settingsStorageKey, JSON.stringify(settings));
            setDarkMode(Boolean(enabled));
            return true;
        } catch (error) {
            console.error('No se pudo guardar la preferencia de modo oscuro.', error);
            return false;
        }
    };

    function setupAccountTheme() {
        const selector = document.getElementById('fqThemeSelector');
        const buttons = Array.from(document.querySelectorAll('[data-theme-apply]'));
        const status = document.getElementById('fqThemeStatus');
        const toggle = document.querySelector('.fq-theme-toggle');
        const themeForm = document.getElementById('fqThemeForm');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        if (!selector) return;

        let isSaving = false;

        function announce(message, isError = false) {
            if (!status) return;
            status.textContent = message;
            status.hidden = false;
            status.classList.toggle('is-error', isError);
        }

        function setTheme(button) {
            const variables = JSON.parse(button.dataset.themeVariables);
            root.dataset.fqTheme = button.dataset.themeApply;
            Object.entries(variables).forEach(([name, value]) => root.style.setProperty(name, value));

            const themeColor = document.querySelector('meta[name="theme-color"]');
            if (themeColor && variables['--fq-bg']) {
                themeColor.setAttribute('content', variables['--fq-bg']);
            }

            selector.dataset.themeCurrent = button.dataset.themeApply;
            buttons.forEach((option) => {
                const selected = option === button;
                option.setAttribute('aria-pressed', String(selected));
                option.textContent = selected ? 'Actual' : 'Aplicar';
                option.closest('[data-theme-option]')?.classList.toggle('is-selected', selected);
            });
            if (toggle) toggle.checked = button.dataset.themeDark === 'true';
        }

        async function saveTheme(button, previousButton) {
            if (isSaving || button.disabled) return;
            if (button.dataset.themeApply === selector.dataset.themeCurrent) {
                announce('Esta apariencia ya está aplicada.');
                return;
            }

            isSaving = true;
            buttons.forEach((option) => { option.disabled = true; });
            setTheme(button);
            announce(`Aplicando ${button.dataset.themeName}...`);

            try {
                const response = await fetch(selector.dataset.themeUrl, {
                    method: 'PUT',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken ?? '',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ theme: button.dataset.themeApply }),
                });
                if (!response.headers.get('content-type')?.includes('application/json')) {
                    throw new Error('El servidor no confirmó el guardado de la apariencia.');
                }
                const result = await response.json();
                if (!response.ok) throw new Error(result.message || 'No se pudo guardar la apariencia.');
                announce(`Apariencia guardada: ${button.dataset.themeName}.`);
            } catch (error) {
                setTheme(previousButton);
                announce(error instanceof Error ? error.message : 'No se pudo guardar la apariencia.', true);
            } finally {
                buttons.forEach((option) => { option.disabled = false; });
                isSaving = false;
            }
        }

        buttons.forEach((button) => {
            button.addEventListener('click', () => {
                const previousButton = buttons.find((option) => option.dataset.themeApply === selector.dataset.themeCurrent);
                if (previousButton) saveTheme(button, previousButton);
            });
        });

        if (toggle && themeForm) {
            toggle.addEventListener('change', () => {
                const quickTheme = toggle.checked ? 'grafito' : 'famfit-original';
                const button = buttons.find((option) => option.dataset.themeApply === quickTheme);
                const previousButton = buttons.find((option) => option.dataset.themeApply === selector.dataset.themeCurrent);
                if (button && previousButton) {
                    saveTheme(button, previousButton);
                } else {
                    toggle.checked = selector.dataset.themeCurrent !== 'famfit-original';
                    announce('No se pudo cambiar la apariencia. Instala las migraciones pendientes.', true);
                }
            });
            themeForm.addEventListener('submit', (event) => event.preventDefault());
        }
    }

    if (!root.hasAttribute('data-fq-theme')) {
        try {
            const serverPreference = root.dataset.fqDarkMode;
            if (serverPreference === 'true' || serverPreference === 'false') {
                window.saveFamfitDarkMode(serverPreference === 'true');
            } else {
                readDarkMode(localStorage.getItem(settingsStorageKey));
            }
        } catch (error) {
            console.warn('No se pudo acceder a la preferencia de tema guardada.');
        }

        window.addEventListener('storage', function (event) {
            if (event.key === settingsStorageKey) {
                readDarkMode(event.newValue);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (root.hasAttribute('data-fq-theme')) {
            setupAccountTheme();
            return;
        }

        const toggle = document.querySelector('.fq-theme-toggle');
        const form = document.getElementById('fqThemeForm');

        if (!toggle) return;

        try {
            const saved = localStorage.getItem(settingsStorageKey);
            if (saved) {
                const settings = JSON.parse(saved);
                if (settings && typeof settings.darkMode === 'boolean') {
                    toggle.checked = settings.darkMode;
                } else {
                    toggle.checked = root.classList.contains('theme-dark');
                }
            } else {
                toggle.checked = root.classList.contains('theme-dark');
            }
        } catch (error) {
            console.error('No se pudo cargar la preferencia de modo oscuro.', error);
            toggle.checked = root.classList.contains('theme-dark');
        }

        toggle.addEventListener('change', function () {
            if (!window.saveFamfitDarkMode(toggle.checked)) {
                toggle.checked = !toggle.checked;
                return;
            }

            if (form) form.requestSubmit();
        });
    });
})();
