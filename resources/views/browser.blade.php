<script>
(() => {
    if (window.GetPayCheckout) {
        return;
    }

    /**
     * Load GetPay checkout SDK once. Safe to call repeatedly.
     * @param {string} scriptUrl
     * @returns {Promise<typeof window.GetPay>}
     */
    function ensureGetPayScript(scriptUrl) {
        return new Promise((resolve, reject) => {
            const url = typeof scriptUrl === 'string' ? scriptUrl.trim() : '';
            if (!url) {
                reject(new Error('GetPay checkout library URL is missing'));
                return;
            }

            if (window.GetPay) {
                resolve(window.GetPay);
                return;
            }

            const selector = `script[data-getpay-checkout="1"][src="${url}"]`;
            let el = document.querySelector(selector);

            const waitForGetPay = () => {
                const started = Date.now();
                const tick = () => {
                    if (window.GetPay) {
                        resolve(window.GetPay);
                        return;
                    }
                    if (Date.now() - started > 8000) {
                        reject(new Error('GetPay SDK loaded but window.GetPay is missing'));
                        return;
                    }
                    window.setTimeout(tick, 25);
                };
                tick();
            };

            if (!el) {
                el = document.createElement('script');
                el.src = url;
                el.async = true;
                el.dataset.getpayCheckout = '1';
                el.addEventListener('load', waitForGetPay);
                el.addEventListener('error', () => reject(new Error('Failed to load GetPay SDK')));
                document.head.appendChild(el);
                return;
            }

            if (window.GetPay) {
                resolve(window.GetPay);
                return;
            }

            el.addEventListener('load', waitForGetPay);
            el.addEventListener('error', () => reject(new Error('Failed to load GetPay SDK')));
        });
    }

    /**
     * Create and initialize a GetPay checkout with the given options object.
     * @param {Record<string, unknown>} options
     * @returns {unknown}
     */
    function initGetPayCheckout(options) {
        if (!window.GetPay) {
            throw new Error('GetPay SDK is not loaded');
        }
        const checkout = new window.GetPay(options);
        checkout.initialize();
        return checkout;
    }

    async function start(checkout, onError) {
        const { payment_url: url, checkout_library_url: library, checkout_options: options } = checkout;
        if (!url || !library || !options?.papInfo || !options?.oprKey) {
            throw new Error('GetPay checkout configuration is incomplete');
        }

        await ensureGetPayScript(library);
        return initGetPayCheckout({
            ...options,
            onError,
            onSuccess: () => window.location.assign(url),
        });
    }

    window.GetPayCheckout = { start, mount };

    /**
     * GetPay page 2: load bundle so SDK remounts UI into #checkout (from page-1 init).
     * A cold checkout initializes from the server-supplied options.
     */
    async function mount(scriptUrl, options) {
        if (window.top !== window.self) {
            window.top.location.href = window.self.location.href;
            return;
        }

        if (window.__getpayPaymentBooted) {
            return;
        }
        window.__getpayPaymentBooted = true;

        const statusEl = document.getElementById('getpay-loading');
        const checkoutEl = document.getElementById('checkout');
        const setStatus = (kind) => {
            if (!statusEl) {
                return;
            }
            const msg =
                kind === 'error'
                    ? statusEl.dataset.error
                    : statusEl.dataset.loading;
            if (msg) {
                statusEl.textContent = msg;
            }
            statusEl.hidden = kind === 'ready';
        };

        const mounted = () => (checkoutEl?.children?.length ?? 0) > 0;

        const waitMounted = async (ms) => {
            const started = Date.now();
            while (Date.now() - started < ms) {
                if (mounted()) {
                    setStatus('ready');
                    return true;
                }
                await new Promise((r) => window.setTimeout(r, 50));
            }
            if (mounted()) {
                setStatus('ready');
                return true;
            }
            return false;
        };

        if (!scriptUrl) {
            setStatus('error');
            return;
        }

        try {
            await ensureGetPayScript(scriptUrl);
            if (await waitMounted(2000)) {
                return;
            }

            initGetPayCheckout({
                ...options,
                onError: () => setStatus('error'),
            });

            if (!(await waitMounted(8000))) {
                setStatus('error');
            }
        } catch {
            setStatus('error');
        }
    }
})();
</script>
