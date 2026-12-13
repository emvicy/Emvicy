/*
    @see public/cdm/scripts/Ws/WsProcessor.js
 */

// function sleep(ms) {
//     return new Promise(resolve => setTimeout(resolve, ms));
// }
//
//
// // Ausgabe Responses
// async function WsProcess(sData) {
//
//     WsProcess2(sData);
//
//     // if (typeof bPNotify !== 'undefined') {
//     //     console.log('bPNotify', bPNotify);
//     // }
//     //
//     // if (typeof conversationInit === 'function') {
//     //     console.log('conversationInit() is defined');  // This runs
//     // } else {
//     //     console.log('conversationInit() is not defined');
//     // }
//
//     var oData = JSON.parse(
//         JSON.parse(sData).data
//     );
//
//     // console.log('oData', oData);
//     // console.log('iClientMid', localStorage.getItem('iClientMid'));
//     // console.log(oData.receiver + ', ' + oData.iClientMid + ' <=?=> ' + localStorage.getItem('iClientMid'));
//
//     // oData {"receiver":"PNnotify","PNotifyType":"notice","user":"robot","message":"Cdm\\Controller\\Ws\\Push::test\n**PUSH TEST** at 2025-03-28 08:21:14\npid: 140506\n","datetime":"2025-03-28 08:21:14"}
//     // oData {"receiver":"Chat","direction":"out","user":"robot","message":"WTF at 1743146523.4094 ms","datetime":"2025-03-28 08:22:03"}
//
//     //--------------------------------------------------------------
//     // Messenger
//     // update nur den Messenger-chat des ausgewählten clients
//     // stelle sicher, dass das modal open ist: (typeof conversationInit === 'function')
//     if ('Messenger' == oData.receiver && oData.oDTCdmModelTableClient.number == localStorage.getItem('iClientMid') && typeof conversationInit === 'function') {
//
//         // MF => Client
//         if ('in' === oData.oDTCdmModelTableMessage.direction) {
//
//             var sAttachment = '';
//
//             // Attachments
//             Object.values(oData.aDTCdmModelTableMessageAttachment).forEach(oDTCdmModelTableMessageAttachment => {
//                 // console.log(oDTCdmModelTableMessageAttachment);
//                 sAttachment += '<li>' +
//                         '<!--show-->' +
//                         '<a class="btn btn-smx btn-outline-primary" ' +
//                             'data-bs-toggle="tooltip" ' +
//                             'data-bs-title="anzeigen" ' +
//                             'data-bs-original-title="anzeigen" ' +
//                             'data-bs-placement="left" ' +
//                             'href="/@/messenger/showfile/' + oDTCdmModelTableMessageAttachment.id + '/' + oDTCdmModelTableMessageAttachment.uuid + '" target="_blank">' +
//                             '<i class="fa fa-file"></i> ' + basename(oDTCdmModelTableMessageAttachment.path) +
//                         '</a>' +
//                         '<!--download-->' +
//                         '<a class="btn btn-smx btn-outline-secondary" ' +
//                             'data-bs-toggle="tooltip" ' +
//                             'data-bs-title="herunterladen" ' +
//                             'data-bs-original-title="herunterladen" ' +
//                             'data-bs-placement="right" ' +
//                             'href="/@/messenger/download/' + oDTCdmModelTableMessageAttachment.id + '/' + oDTCdmModelTableMessageAttachment.uuid + '">' +
//                             '<i class="fa fa-download"></i>' +
//                         '</a>' +
//                     '</li>';
//             });
//
//             // conversation News Box (rechts)
//             $('#idConversation').append(
//                 '<div class="card float-end" style="width: 75%;position: relative;">\n' +
//                     '<!--Nachricht-->' +
//                     '<div class="card-header bg-success-subtle">\n' +
//                         '<span><kbd><i class="fa fa-envelope"></i> #' + oData.oDTCdmModelTableMessage.id + '</kbd></span>' +
//                         '<span>\n' +
//                             '<code>Nachricht</code>\n' +
//                             '<small class="float-end">\n' +
//                                 '<i class="fa fa-user"></i><code>' + oData.oDTCdmModelTableUser.lastname + ', ' + oData.oDTCdmModelTableUser.forename + '</code>' +
//                                 oData.oDTCdmModelTableMessage.stampCreate + '\n' +
//                             '</small>\n' +
//                         '</span>\n' +
//                     '</div>\n' +
//                     '<div class="padding5 card-body bg-success-subtle" style="padding: 0 5px; width: 100% !important;">\n' +
//                         '' + oData.oDTCdmModelTableMessage.message + '\n' +
//                     '</div>' +
//                     '<!--Attachments-->' +
//                     // '<div class="card-footer bg-success-subtle"><ul id="' + oData.oDTCdmModelTableMessage.id + '"></ul></div>' +
//                     '<div class="card-footer bg-success-subtle"><ul>' + sAttachment + '</ul></div>' +
//                 '</div>'
//             );
//         }
//         // Client => MF
//         else if ('out' === oData.oDTCdmModelTableMessage.direction) {
//
//             // console.log('oData', oData);
//             // warte 3 Sekunden - falls Client Attachments sendet, werden diese erst nach der message gespeichert und liegen somit erst später vor
//             await sleep(3000);
//
//             var sAttachment = '';
//
//             // wenn Client von MSP aus gesendet hat, dann erfrage hier immer potentielle Attachments zur Message
//             $.get('/@/ajax/message/' + oData.oDTCdmModelTableMessage.id + '/attachments', function(oResponse, status) {
//
//                 // console.log('ajax oResponse', oResponse);
//
//                 // Attachments
//                 Object.values(oResponse).forEach(oDTCdmModelTableMessageAttachment => {
//                     // console.log(oDTCdmModelTableMessageAttachment);
//                     sAttachment += '<li>' +
//                             '<!--show-->' +
//                             '<a class="btn btn-smx btn-outline-primary" ' +
//                                 'data-bs-toggle="tooltip" ' +
//                                 'data-bs-title="anzeigen" ' +
//                                 'data-bs-original-title="anzeigen" ' +
//                                 'data-bs-placement="left" ' +
//                                 'href="/@/messenger/showfile/' + oDTCdmModelTableMessageAttachment.id + '/' + oDTCdmModelTableMessageAttachment.uuid + '" target="_blank">' +
//                                 '<i class="fa fa-file"></i> ' + basename(oDTCdmModelTableMessageAttachment.path) +
//                             '</a>' +
//                             '<!--download-->' +
//                             '<a class="btn btn-smx btn-outline-secondary" ' +
//                                 'data-bs-toggle="tooltip" ' +
//                                 'data-bs-title="herunterladen" ' +
//                                 'data-bs-original-title="herunterladen" ' +
//                                 'data-bs-placement="right" ' +
//                                 'href="/@/messenger/download/' + oDTCdmModelTableMessageAttachment.id + '/' + oDTCdmModelTableMessageAttachment.uuid + '">' +
//                                 '<i class="fa fa-download"></i>' +
//                             '</a>' +
//                         '</li>';
//                 });
//                 // console.log('ajax sAttachment', sAttachment);
//             });
//
//             // warte auf Ergebnis der ajax Anfrage zu Attachments
//             await sleep(3000);
//             // console.log('conversation News Box (links)');
//
//             // conversation News Box (links)
//             $('#idConversation').append(
//                 '<div class="card float-start" style="width: 75%;position: relative;">\n' +
//                     '<!--Nachricht-->' +
//                     '<div class="card-header bg-danger-subtle">\n' +
//                         '<span><kbd><i class="fa fa-envelope"></i> #' + oData.oDTCdmModelTableMessage.id + '</kbd></span>' +
//                         '<span>\n' +
//                             '<code>Nachricht</code>\n' +
//                             '<small class="float-end">\n' +
//                                 '<i class="fa fa-building-user"></i><code>' + oData.oDTCdmModelTableClient.name + '</code>' +
//                                 oData.oDTCdmModelTableMessage.stampCreate + '\n' +
//                             '</small>\n' +
//                         '</span>\n' +
//                     '</div>\n' +
//                     '<div class="padding5 card-body bg-danger-subtle" style="padding: 0 5px; width: 100% !important;">\n' +
//                         '' + oData.oDTCdmModelTableMessage.message + '\n' +
//                     '</div>' +
//                     '<!--Attachments-->' +
//                     // '<div class="card-footer bg-success-subtle"><ul id="' + oData.oDTCdmModelTableMessage.id + '"></ul></div>' +
//                     ((false === ('' === sAttachment)) ? '<div class="card-footer bg-danger-subtle"><ul>' + sAttachment + '</ul></div>' : '') +
//                 '</div>'
//             );
//         } else {
//             // conversation Info Box (mittig)
//             $('#idConversation').append(
//                 '<div class="card" style="width: 60%;margin: auto;margin-bottom: 10px;">\n' +
//                     '<div class="card-header-pills bg-warning-subtle">\n' +
//                         '<i class="fa fa-circle-info"></i>\n' +
//                         '<span>\n' +
//                             '<code>' + oData.oDTCdmModelTableUser.lastname + ', ' + oData.oDTCdmModelTableUser.forename + '</code>\n' +
//                             '<small class="float-end">\n' + oData.oDTCdmModelTableMessage.stampCreate + '\n' + '</small>\n' +
//                         '</span>\n' +
//                     '</div>\n' +
//                     '<div class="padding5 card-body bg-warning-subtle" style="padding: 0 5px; width: 100% !important;">\n' +
//                         '' + oData.oDTCdmModelTableMessage.message + '\n' +
//                     '</div>' +
//                     '<!--Attachments-->' +
//                     // '<div class="card-footer bg-success-subtle"><ul id="' + oData.oDTCdmModelTableMessage.id + '"></ul></div>' +
//                     ((false === ('' === sAttachment)) ? '<div class="card-footer bg-warning-subtle"><ul>' + sAttachment + '</ul></div>' : '') +
//                 '</div>'
//             );
//         }
//
//         // @see modules/Cdm/templates/Backend/content/messenger/conversation.tpl:216
//         conversationInit();
//     }
//     //--------------------------------------------------------------
//     // PNotify
//     // else if ('PNnotify' === oData.receiver)
//     // {
//     //     new WsPNnotify(sData).process();
//     // }
// }