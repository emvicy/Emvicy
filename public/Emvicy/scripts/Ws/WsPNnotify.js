
class WsPNnotify {

    constructor(oData) {
        this.oData = oData;
    }

    /**
     * DTWsPackage::create()
     *     ->set_sData(json_encode(array(
     *         'channel' => 'PNnotify',
     *         'PNotifyType' => 'info',
     *         'user' => Backend::getLoginUser()->get_email(),
     *         'message' => "Prozeß XY ist erledigt.",
     *         'datetime' => date("Y-m-d H:i:s", time())
     *     )))
     *
     * @returns {boolean}
     */
    process () {

        // // avoid using this if global var is set to false
        // if (typeof bWsPNnotify !== 'undefined' && false === bWsPNnotify) {
        //     return false;
        // }

        var stack_topright = {"dir1": "down", "dir2": "left", "push": "top"};
        var stack_topleft = {"dir1": "down", "dir2": "right", "push": "top"};
        var stack_bottomright = {"dir1": "up", "dir2": "up", "push": "top"};
        var stack_bottomleft = {"dir1": "up", "dir2": "up", "push": "top"};
        var stack_modal = {"dir1": "down", "dir2": "right", "push": "top", "modal": true, "overlay_close": true};
        var stack_bar_top = {"dir1": "down", "dir2": "right", "push": "top", "spacing1": 0, "spacing2": 0};
        var stack_bar_bottom = {"dir1": "up", "dir2": "right", "spacing1": 0, "spacing2": 0};
        var stack_context = {"dir1": "down", "dir2": "left", "context": $("#stack-context")};

        var sClass = "stack-topright";
        var oStack = stack_topright;

        if ('info' === this.oData.PNotifyType) {
            var sClass = "stack-topleft";
            var oStack = stack_topleft;
        }
        if ('success' === this.oData.PNotifyType) {
            var sClass = "stack-topright";
            var oStack = stack_topright;
        }
        if ('notice' === this.oData.PNotifyType) {
            var sClass = "stack-bottomright";
            var oStack = stack_bottomright;
        }
        if ('error' === this.oData.PNotifyType) {
            var sClass = "stack-bottomleft";
            var oStack = stack_bottomleft;
        }

        var oShowdown = new showdown.Converter();
        var sText = this.oData.message;

        // PNotify.desktop.permission();
        new PNotify({
            title: this.oData.PNotifyType,
            text: oShowdown.makeHtml(sText),
            addclass: sClass,
            stack: oStack,
            type: this.oData.PNotifyType,
            textTrusted: true,
            desktop: {
                desktop: true,
                title: this.oData.PNotifyType,
                icon: '/Ws_old/assets/' + this.oData.PNotifyType + '.png',
                text: sText.replace(/<\/?[^>]+(>|$)/g, "")
            }
        });
    }
}