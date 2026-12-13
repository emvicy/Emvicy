
class WsOnBoarding {

    constructor(oData) {
        this.oData = oData;
    }

    /**
     * how to use
     *
     * $oDTWsPackage = DTWsPackage::create()
     *     ->set_sData(json_encode(array(
     *         'channel' => 'WsOnBoarding',
     *         'text' => "## Neuer Mandant\n· Name: **FOO**\n· MID: [12345](/@/client/2/detail)\n· USt-IdNr: `DE78923797`",
     *         'type' => 'success',
     *         'delay' => 10000
     *     )));
     */
    process () {

        // avoid using this if global var is set to false
        if (typeof bWsOnBoarding !== 'undefined' && false === bWsOnBoarding) {
            return false;
        }

        // console.log('this.oData', this.oData);

        // markdown to markup; and remove surrounding <p></p> tags afterward
        var oShowdown = new showdown.Converter();
        var sHtml = oShowdown.makeHtml(this.oData.text);
        var sHtml = (sHtml.substring(sHtml.indexOf('>') + 1, sHtml.lastIndexOf('<')));

        // defaults / fallbacks
        ('undefined' === this.oData.type) ? this.oData.type = 'success' : false;
        ('undefined' === this.oData.delay) ? this.oData.delay = 10000 : false;

        // PNotify.desktop.permission();
        new PNotify({
            title: this.oData.type,
            text: sHtml,
            addclass: "stack-topleft",
            stack: {"dir1": "down", "dir2": "right", "push": "top"},
            type: this.oData.type,
            textTrusted: true,
            desktop: {
                desktop: true,
                title: this.oData.type,
                icon: '/Ws_old/assets/' + this.oData.type + '.png',
                text: sHtml.replace(/<\/?[^>]+(>|$)/g, "")
            }
        });
    }
}