
class WsProcessor {

    // @example: aProcessor = [{"channel": "PNnotify", "class": WsPNnotify}];
    aProcessor = [];

    constructor(sData) {
        console.log('sData', sData);
        this.oData = JSON.parse(
            JSON.parse(sData).data
        );
    }

    registerProcessor (oProcessor) {
        this.aProcessor.push(oProcessor);
    }

    run () {

        // detect matching processors due to
        // what is sent in "this.oData.channel"
        let aProcessorMatch = this.aProcessor.filter((oProcessor)=>oProcessor.channel === this.oData.channel);

        // run them
        aProcessorMatch.forEach(oProcessor => {

            // // pass/deny on user settings; Tabelle: CdmModelDBTableNotification
            // var aUserNotification = JSON.parse(localStorage.getItem('aUserNotification'));
            //
            // // gar keine Settings vorhanden: deny
            // if (0 === Object.keys(aUserNotification).length) {
            //     return false;
            // }
            //
            // // Settings vorhanden...
            // if (Object.keys(aUserNotification).length > 0) {
            //
            //     let aNotificationMatch = Object.entries(aUserNotification).filter(
            //         (aData)=> (aData[1].name === oProcessor.channel && aData[1].active === 1)
            //     );
            //
            //     // ...aber keine Freigabe: deny
            //     if (0 === aNotificationMatch.length) {
            //         return false;
            //     }
            // }

            console.log('this.oData', this.oData);

            // pass!
            new oProcessor.class(this.oData).process();
        });
    }
}

function WsProcess(sData) {

    console.log('sData', sData);
    var oWsProcessor = new WsProcessor(sData);

    oWsProcessor.registerProcessor({"channel": "WsPNnotify", "class": WsPNnotify});
    // oWsProcessor.registerProcessor({"channel": "WsLogin", "class": WsPNnotify});
    // oWsProcessor.registerProcessor({"channel": "WsLogout", "class": WsPNnotify});
    // oWsProcessor.registerProcessor({"channel": "WsMessenger", "class": WsMessenger});
    // oWsProcessor.registerProcessor({"channel": "WsError", "class": WsAlert});
    // oWsProcessor.registerProcessor({"channel": "WsQueue", "class": WsAlert});
    // oWsProcessor.registerProcessor({"channel": "WsRequest", "class": WsAlert});
    // oWsProcessor.registerProcessor({"channel": "WsRequestNoTrack", "class": WsAlert});
    // oWsProcessor.registerProcessor({"channel": "WsRequestEasybill", "class": WsAlert});
    // oWsProcessor.registerProcessor({"channel": "WsOnBoarding", "class": WsOnBoarding});

    oWsProcessor.run();
}