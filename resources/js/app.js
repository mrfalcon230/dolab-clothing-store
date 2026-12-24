import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * Light / dark theme. The choice is stored per browser; the inline script in
 * the layout has already applied it before first paint.
 */
Alpine.data('themeToggle', () => ({
    dark: document.documentElement.classList.contains('dark'),

    toggle() {
        this.dark = !this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        try {
            localStorage.setItem('dolab-theme', this.dark ? 'dark' : 'light');
        } catch (e) {
            // private mode: the choice just will not persist
        }
    },
}));

/**
 * Size x color picker on the product page.
 *
 * Every combination is its own stock row, so the picker has to know which
 * combinations exist before it can disable a size.
 */
Alpine.data('variantPicker', (config) => ({
    variants: config.variants,
    colorId: config.colorId,
    sizeId: config.sizeId,
    quantity: 1,
    busy: false,
    message: '',
    messageOk: false,

    get variant() {
        return this.variants.find((v) => v.sizeId === this.sizeId && v.colorId === this.colorId) || null;
    },

    get stock() {
        return this.variant ? this.variant.stock : 0;
    },

    get maxQuantity() {
        return Math.max(1, Math.min(10, this.stock));
    },

    get canAdd() {
        return this.variant !== null && this.stock >= this.quantity && this.quantity > 0;
    },

    get stockLabel() {
        if (!this.variant) return 'التركيبة دي مش موجودة';
        if (this.stock === 0) return 'خلص من المخزون';
        if (this.stock <= 3) return `آخر ${this.stock} قطعة`;
        return `متاح ${this.stock} قطعة`;
    },

    get selectedColorName() {
        return config.colorNames[this.colorId] || '';
    },

    get selectedSizeName() {
        return config.sizeNames[this.sizeId] || '';
    },

    get whatsappHref() {
        const lines = [
            'أهلًا دولاب 👋',
            `عايز أطلب: ${config.productName}`,
            `المقاس: ${this.selectedSizeName || '-'} / اللون: ${this.selectedColorName || '-'}`,
            `الكمية: ${this.quantity}`,
            `السعر: ${config.price}`,
        ];

        return `https://wa.me/${config.whatsappNumber}?text=${encodeURIComponent(lines.join('\n'))}`;
    },

    stockForSize(sizeId) {
        const match = this.variants.find((v) => v.sizeId === sizeId && v.colorId === this.colorId);

        return match ? match.stock : 0;
    },

    selectColor(id) {
        this.colorId = id;
        this.message = '';
        if (this.stockForSize(this.sizeId) === 0) {
            const fallback = this.variants.find((v) => v.colorId === id && v.stock > 0);
            if (fallback) this.sizeId = fallback.sizeId;
        }
        this.quantity = 1;
    },

    selectSize(id) {
        this.sizeId = id;
        this.quantity = 1;
        this.message = '';
    },

    increment() {
        if (this.quantity < this.maxQuantity) this.quantity++;
    },

    decrement() {
        if (this.quantity > 1) this.quantity--;
    },

    async add() {
        if (!this.canAdd || this.busy) return;

        this.busy = true;
        this.message = '';

        try {
            const response = await fetch(config.endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': config.csrf,
                },
                body: JSON.stringify({ variant_id: this.variant.id, quantity: this.quantity }),
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                this.messageOk = false;
                this.message = data.message || 'حصلت مشكلة. جرّب تاني.';
                return;
            }

            this.messageOk = true;
            this.message = data.message || 'اتضافت للسلة ✅';
            window.dispatchEvent(new CustomEvent('cart:updated', { detail: { count: data.count } }));
        } catch (e) {
            this.messageOk = false;
            this.message = 'مش قادرين نوصل للسيرفر. جرّب تاني.';
        } finally {
            this.busy = false;
        }
    },
}));

/**
 * Product gallery thumbnails.
 */
Alpine.data('gallery', (images) => ({
    images,
    active: 0,
    show(index) {
        this.active = index;
    },
}));

/**
 * Checkout: totals follow the chosen governorate, payment method and coupon.
 */
Alpine.data('checkout', (config) => ({
    governorateId: config.governorateId || '',
    method: config.method || 'cod',
    totals: config.totals,
    loading: false,

    get codSelected() {
        return this.method === 'cod';
    },

    async refresh() {
        if (!this.governorateId) return;

        this.loading = true;

        try {
            const url = new URL(config.quoteUrl, window.location.origin);
            url.searchParams.set('governorate_id', this.governorateId);
            url.searchParams.set('payment_method', this.method);

            const response = await fetch(url, { headers: { Accept: 'application/json' } });

            if (response.ok) {
                this.totals = await response.json();
            }
        } catch (e) {
            // the server-rendered totals stay on screen
        } finally {
            this.loading = false;
        }
    },
}));

Alpine.start();
