define( [
    'Magento_Ui/js/grid/columns/column',
    'jquery',
    'mage/translate',
    'Magento_Ui/js/modal/modal'
], function ( Column, $, $t ) {
    'use strict';

    return Column.extend( {
        defaults: {
            bodyTmpl: 'Orangecat_ViewLog/grid/cells/graphql-log-data'
        },

        /**
         * Show log data in a modal
         *
         * @param {Object} row
         */
        showQuery: function ( row ) {
            var self = this,
                fieldName = this.index, // Use the column's index
                rawData = row[fieldName + '_raw'] || row[fieldName], // Get raw data
                formattedData = '';

            try {
                // Try to format as JSON if possible
                var jsonObj = JSON.parse( rawData );
                formattedData = JSON.stringify( jsonObj, null, 4 );
            } catch ( e ) {
                // If not JSON, just use the raw string
                formattedData = rawData;
            }

            var modalHtml = '<div class="graphql-query-modal"><pre>' +
                $( '<div/>' ).text( formattedData ).html() +
                '</pre></div>';

            var popup = $( '<div/>' ).html( modalHtml ).modal( {
                title: $t( this.label + ' Details' ), // Dynamic title based on column label
                type: 'popup',
                buttons: [{
                    text: $t( 'Close' ),
                    class: 'action-secondary',
                    click: function () {
                        this.closeModal();
                    }
                }]
            } );

            popup.modal( 'openModal' );
        }
    } );
} );
