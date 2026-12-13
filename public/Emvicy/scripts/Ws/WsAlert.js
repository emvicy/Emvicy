
class WsAlert {

    constructor(oData) {
        this.oData = oData;
    }

    /**
     * howto use
     *
     * \Ws\Model\Ws::init()->push(\Ws\DataType\DTWsPackage::create()
     *     ->set_sData(json_encode(array(
     *         'channel' => 'WsAlert',
     *         'text' => '<kbd class="padding5 shadow">**' . strtoupper($oDTRequestIn->get_requestMethod()) . '**: `' . $oDTRequestIn->get_path() . '`' . '</kbd><br>',
     *         'position' => 'left', // left|right
     *         'delay' => rand(3000, 5000)
     *     ))));
     */
    process () {

        // avoid using this if global var is set to false
        if (typeof bWsAlert !== 'undefined' && false === bWsAlert) {
            return false;
        }

        // markdown to markup; and remove surrounding <p></p> tags afterward
        var oShowdown = new showdown.Converter();
        var sHtml = oShowdown.makeHtml(this.oData.text);
        var sHtml = (sHtml.substring(sHtml.indexOf('>') + 1, sHtml.lastIndexOf('<')));

        if ('undefined' === this.oData.position) { this.oData.position = 'left'; }
        var sId = 'WsAlert' + this.oData.position;

        // container
        if ($('#WsAlert').length === 0) {
            // rechts
            if ('right' === this.oData.position) {
                $('body').append('<div id="' + sId + '" class="toast-container text-sm-end" style="position: fixed; top: 20px; right: 20px;z-index: 9999999999;"></div>');
            }
            // links
            else{
                $('body').append('<div id="' + sId + '" class="toast-container" style="position: fixed; top: 20px; left: 20px;z-index: 9999999999;"></div>');
            }
        }

        // content for container
        $(sHtml)
            .appendTo('#' + sId)
            .delay(this.oData.delay)
            .queue(function(){
                $(this).fadeOut().remove();
            });
    }
}