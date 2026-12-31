(function () {
    const { registerPaymentMethod } = window.wc.wcBlocksRegistry;
    const { getSetting } = window.wc.wcSettings;
    const { createElement } = window.wp.element;
    const { decodeEntities } = window.wp.htmlEntities;
    const { __ } = window.wp.i18n;

    const settings = getSetting('bitcart_data', {});
    const defaultLabel = __('Bitcoin', 'bitcart');
    const label = decodeEntities(settings.title) || defaultLabel;

    const Content = function () {
        return createElement(
            'div',
            null,
            decodeEntities(
                settings.description ||
                    __('You will be redirected to Bitcart to complete your purchase.', 'bitcart')
            )
        );
    };

    const Label = function (props) {
        const { PaymentMethodLabel } = props.components;
        const labelElement = createElement(PaymentMethodLabel, { text: label });

        if (!settings.icon) {
            return labelElement;
        }

        return createElement(
            'span',
            {
                style: {
                    display: 'inline-flex',
                    alignItems: 'center',
                    gap: '0.5em',
                },
            },
            labelElement,
            createElement('img', {
                src: settings.icon,
                alt: label,
                style: {
                    maxHeight: '24px',
                    width: 'auto',
                },
            })
        );
    };

    registerPaymentMethod({
        name: 'bitcart',
        label: createElement(Label, null),
        content: createElement(Content, null),
        edit: createElement(Content, null),
        canMakePayment: function () {
            return true;
        },
        ariaLabel: label,
        placeOrderButtonLabel: decodeEntities(
            settings.placeOrderButtonLabel || __('Proceed to Bitcart', 'bitcart')
        ),
        supports: {
            features: settings.supports || ['products'],
        },
    });
})();
