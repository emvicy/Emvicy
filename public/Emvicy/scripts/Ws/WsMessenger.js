 
class WsMessenger {

    constructor(oData) {
        this.oData = oData;
    }

    /**
     * // a message
     * \Ws\Model\Ws::init()->push(\Ws\DataType\DTWsPackage::create()
     *     ->set_sData(json_encode(array(
     *         'channel' => 'WsMessenger',
     *         'oDTCdmModelTableMessage' => \MVC\Convert::objectToArray($oDTCdmModelTableMessage),
     *         'oDTCdmModelTableUser' => (false === empty($oDTCdmModelTableMessage->get_id_CdmModelTableUser()))
     *             ? \MVC\Convert::objectToArray(\Cdm\Model\DB::use()->oCdmModelTableUser->getOnId($oDTCdmModelTableMessage->get_id_CdmModelTableUser()))
     *             : \Cdm\Model\DB::use()->oCdmModelTableUser->getOnNickname('robot'),
     *         'oDTCdmModelTableClient' => \MVC\Convert::objectToArray(\Cdm\Model\DB::use()->oCdmModelTableClient->getOnId($oDTCdmModelTableMessage->get_id_CdmModelTableClient())),
     *     ))));
     *
     * // add an attachment to an existing message
     * \Ws\Model\Ws::init()->push(\Ws\DataType\DTWsPackage::create()
     *     ->set_sData(json_encode(array(
     *         'channel' => 'WsMessenger',
     *         'oDTCdmModelTableMessageAttachment' => \MVC\Convert::objectToArray($oDTCdmModelTableMessageAttachment)
     *     ))));
     *
     * @returns {boolean}
     */
    process () {

        // avoid using this if global var is set to false
        if (typeof bWsMessenger !== 'undefined' && false === bWsMessenger) {
            return false;
        }

        // add an attachment to an existing message
        if ('object' === typeof this.oData.oDTCdmModelTableMessageAttachment) {

            $('#message' + this.oData.oDTCdmModelTableMessageAttachment.id_CdmModelTableMessage + ' .attachments').append(
                '<li>' +
                    '<!--show-->' +
                    '<a class="btn btn-smx btn-outline-primary" ' +
                        'data-bs-toggle="tooltip" ' +
                        'data-bs-title="anzeigen" ' +
                        'data-bs-original-title="anzeigen" ' +
                        'data-bs-placement="left" ' +
                        'href="/@/messenger/showfile/' + this.oData.oDTCdmModelTableMessageAttachment.id + '/' + this.oData.oDTCdmModelTableMessageAttachment.uuid + '" target="_blank">' +
                        '<i class="fa fa-file"></i> ' + basename(this.oData.oDTCdmModelTableMessageAttachment.path) +
                    '</a>' +
                    '<!--download-->' +
                    '<a class="btn btn-smx btn-outline-secondary" ' +
                        'data-bs-toggle="tooltip" ' +
                        'data-bs-title="herunterladen" ' +
                        'data-bs-original-title="herunterladen" ' +
                        'data-bs-placement="right" ' +
                        'href="/@/messenger/download/' + this.oData.oDTCdmModelTableMessageAttachment.id + '/' + this.oData.oDTCdmModelTableMessageAttachment.uuid + '">' +
                        '<i class="fa fa-download"></i>' +
                    '</a>' +
                '</li>'
            );
        }
        // message
        // update allein den Messenger-chat des ausgewählten clients
        // stelle sicher, dass das modal open ist: (typeof conversationInit === 'function')
        else if (
            true === Object.hasOwn(this.oData, 'oDTCdmModelTableClient') &&
            this.oData.oDTCdmModelTableClient.number == localStorage.getItem('iClientMid')
        ) {
            // markdown to markup; and remove surrounding <p></p> tags afterward
            var oShowdown = new showdown.Converter();
            var sSubject = oShowdown.makeHtml(this.oData.oDTCdmModelTableMessage.subject);
            var sSubject = (sSubject.substring(sSubject.indexOf('>') + 1, sSubject.lastIndexOf('<')));
            var sMessage = oShowdown.makeHtml(this.oData.oDTCdmModelTableMessage.message);
            var sMessage = (sMessage.substring(sMessage.indexOf('>') + 1, sMessage.lastIndexOf('<')));

            // MF => Client
            if ('in' === this.oData.oDTCdmModelTableMessage.direction) {
                // conversation News Box (rechts)
                $('#idConversation').append(
                    '<div id="message' + this.oData.oDTCdmModelTableMessage.id + '" class="card float-end" style="width: 75%;position: relative;">\n' +
                    '<!--Nachricht-->' +
                    '<div class="card-header bg-success-subtle">\n' +
                    '<span><kbd><i class="fa fa-envelope"></i> #' + this.oData.oDTCdmModelTableMessage.id + '</kbd></span>' +
                    '<span>\n' +
                    '<code>' + (('' === sSubject) ? 'Nachricht' : sSubject) + '</code>\n' +
                    '<small class="float-end">\n' +
                    '<i class="fa fa-user"></i><code>' + this.oData.oDTCdmModelTableUser.lastname + ', ' + this.oData.oDTCdmModelTableUser.forename + '</code>' +
                    this.oData.oDTCdmModelTableMessage.stampCreate + '\n' +
                    '</small>\n' +
                    '</span>\n' +
                    '</div>\n' +
                    '<div class="padding5 card-body bg-success-subtle" style="padding: 0 5px; width: 100% !important;">\n' +
                    '' + sMessage + '\n' +
                    '</div>' +
                    '<!--Attachments-->' +
                    '<div class="card-footer bg-success-subtle"><ul class="attachments"></ul></div>' +
                    '</div>'
                );
            }
            // Client => MF
            else if ('out' === this.oData.oDTCdmModelTableMessage.direction) {

                // conversation News Box (links)
                $('#idConversation').append(
                    '<div id="message' + this.oData.oDTCdmModelTableMessage.id + '" class="card float-start" style="width: 75%;position: relative;">\n' +
                    '<!--Nachricht-->' +
                    '<div class="card-header bg-danger-subtle">\n' +
                    '<span><kbd><i class="fa fa-envelope"></i> #' + this.oData.oDTCdmModelTableMessage.id + '</kbd></span>' +
                    '<span>\n' +
                    '<code>' + (('' === sSubject) ? 'Nachricht' : sSubject) + '</code>\n' +
                    '<small class="float-end">\n' +
                    '<i class="fa fa-building-user"></i><code>' + this.oData.oDTCdmModelTableClient.name + '</code>' +
                    this.oData.oDTCdmModelTableMessage.stampCreate + '\n' +
                    '</small>\n' +
                    '</span>\n' +
                    '</div>\n' +
                    '<div class="padding5 card-body bg-danger-subtle" style="padding: 0 5px; width: 100% !important;">\n' +
                    '' + sMessage + '\n' +
                    '</div>' +
                    '<!--Attachments-->' +
                    '<div class="card-footer bg-danger-subtle"><ul class="attachments"></ul></div>' +
                    '</div>'
                );
            }
            else {
                // conversation Info Box (mittig)
                $('#idConversation').append(
                    '<div id="message' + this.oData.oDTCdmModelTableMessage.id + '" class="card" style="width: 60%;margin: auto;margin-bottom: 10px;">\n' +
                    '<div class="card-header-pills bg-warning-subtle">\n' +
                    '<i class="fa fa-circle-info"></i>\n' +
                    '<span>\n' +
                    '<code>' + this.oData.oDTCdmModelTableUser.lastname + ', ' + this.oData.oDTCdmModelTableUser.forename + '</code>\n' +
                    '<small class="float-end">\n' + this.oData.oDTCdmModelTableMessage.stampCreate + '\n' + '</small>\n' +
                    '</span>\n' +
                    '</div>\n' +
                    '<div class="padding5 card-body bg-warning-subtle" style="padding: 0 5px; width: 100% !important;">\n' +
                    '' + sMessage + '\n' +
                    '</div>' +
                    '<!--Attachments-->' +
                    '<div class="card-footer bg-warning-subtle"><ul class="attachments"></ul></div>' +
                    '</div>'
                );
            }
        }

        if (typeof conversationInit === 'function') {
            // @see modules/Cdm/templates/Backend/content/messenger/conversation.tpl:216
            conversationInit();
        }
    }
}