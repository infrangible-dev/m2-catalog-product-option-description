/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

define([
    'jquery',
    'priceUtils'
], function ($, priceUtils) {
    'use strict';

    /**
     * The short descriptions of an option and its values.
     *
     * @typedef {Object} OptionDescriptions
     * @property {String} [description]
     * @property {Object.<String, String>} [values]
     */

    $.widget('mage.productOptionsDescription', {
        options: {
            descriptions: {},
            optionSelector: '.product-custom-option[name]',
            titleSelector: '.field > .label, .field > fieldset > .legend'
        },

        /**
         * Shows the descriptions, and updates them after each change of an option.
         *
         * @private
         */
        _create: function () {
            this.element.on('change', this.options.optionSelector, (event) => {
                this._render(priceUtils.findOptionId(event.target));
            });

            Object.keys(this.options.descriptions).forEach(this._render.bind(this));
        },

        /**
         * Shows the descriptions of the selected values of an option, or else the one of the option.
         *
         * @param {String} optionId
         * @private
         */
        _render: function (optionId) {
            const wrapper = this.element.find('[data-option-id="' + optionId + '"]');

            wrapper.find('.product-option-short-description').remove();

            wrapper.find(this.options.titleSelector).first().after(
                this._getDescriptions(optionId, this._getSelectedValues(wrapper)).map(
                    (description) => $('<div>', { class: 'product-option-short-description', html: description })
                )
            );
        },

        /**
         * Returns the descriptions to show.
         *
         * @param {String} optionId
         * @param {String[]} values
         *
         * @return {String[]}
         * @private
         */
        _getDescriptions: function (optionId, values) {
            const config = this._getOptionConfig(optionId),
                descriptions = values.map((value) => (config.values || {})[value]).filter(Boolean);

            return descriptions.length === 0 && config.description ? [config.description] : descriptions;
        },

        /**
         * Returns the short descriptions of an option and its values.
         *
         * @param {String} optionId
         *
         * @return {OptionDescriptions}
         * @private
         */
        _getOptionConfig: function (optionId) {
            return this.options.descriptions[optionId] || {};
        },

        /**
         * Returns the IDs of the selected values of an option.
         *
         * @param {jQuery} wrapper
         *
         * @return {String[]}
         * @private
         */
        _getSelectedValues: function (wrapper) {
            return wrapper.find('select, :radio:checked, :checkbox:checked').filter(this.options.optionSelector).get()
                .flatMap((field) => $(field).val());
        }
    });

    return $.mage.productOptionsDescription;
});
