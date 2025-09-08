/*define([
    "jquery",
    "core/ajax",
    "core/templates",
    "core/notification",
    "core/str",
], function ($, ajax, templates, notification,str) {
    return {
        init: function() {
            //$('#id_fill_ai_grade').on('click', function() {
            $('#loadaigrades').on('click', function() {

                var url = window.location.href;
                var cmid = getURLParameter("id", url);
                // var slot = getURLParameter("slot", url);
                // var qid = $(this).attr('data-qid');

                console.log('USER asdada asdad sdsf sdsd');
                console.log(cmid);
                //console.log(slot);
                
                $.ajax({
                    url: M.cfg.wwwroot + '/local/forum/ajax.php',
                    method: 'POST',
                    data: {
                        action: 'getgrades',
                        attemptid: attemptid,
                        qid: qid,
                        sesskey: M.cfg.sesskey
                    },
                    success: function (data) {
                        try {
                            if (data.status) {
                                if (data.errormessage) {
                                    notification.alert(
                                        'Grading Issue',
                                        `There is some issue with the following message: <strong>${data.errormessage}</strong>. Kindly grade this manually.`,
                                        'OK'
                                    );
                                } else {
                                    const editorDiv = $('#q'+attemptid+'\\:'+slot+'_-comment_ideditable')[0];
                                    if (editorDiv) {
                                        editorDiv.focus();
                                        editorDiv.click();
                                        editorDiv.innerHTML = data.feedback;
                                        editorDiv.dispatchEvent(new Event('input', { bubbles: true }));
                                    }

                                    $('#q'+attemptid+'\\:'+slot+'_-mark').val(data.grade); // Use response grade if available
                                }
                            } else {
                                notification.alert('Error', 'There is some issue. Please try again later.', 'OK');
                            }
                        } catch (err) {
                            notification.exception(err);
                        }
                    },
                    error: function (err) {
                        notification.alert('AJAX Error', err.statusText || 'Unknown error', 'OK');
                    }
                });
            });
        }
    };

    function getURLParameter(name, url) {
        return (
                decodeURIComponent(
                        (new RegExp("[?|&]" + name + "=" + "([^&;]+?)(&|#|;|$)").exec(
                                url
                                ) || [null, ""])[1].replace(/\+/g, "%20")
                        ) || null
                );
    }
});*/


define([
    "jquery",
    "core/ajax",
    "core/templates",
    "core/notification",
    "core/str",
], function ($, ajax, templates, notification,str) {
    return /** @alias module:block_programs/programs */ {
        /**
         *
         * @method int]it
         */
        init: function () {
            var url = window.location.href;
            var cmid = getURLParameter("id", url);
            var userid = 3; //getURLParameter("userid", url);
            $(document).on("click","#loadaigrade", function (e) {
                $.ajax({
                    url: M.cfg.wwwroot + '/local/forum/ajax.php',
                    method: 'POST',
                    data: {
                        action: 'getgrades',
                        cmid: cmid,
                        userid: userid,
                        sesskey: M.cfg.sesskey
                    },
                    success: function (data) {
                        
                            if (data.status) {
                                if (data.errormessage !== null) {
                                    const message = 'There is some issue with following message "' +
                                            `<strong>${data.errormessage}</strong>` + '" kindly grade this manually';
                                    notification.alert('Grading Issue', message, 'OK');
                                } else {

                                    console.log('sasas');
                                    // const rubricdata = JSON.parse(data.rubricbreakdown);
                                    // rubricdata.forEach(item => {
                                    //     const elementID = `advancedgrading-criteria-${item.criterionid}-levels-${item.selectedlevelid}`;
                                    //     const feedbckelement = `advancedgrading-criteria-${item.criterionid}-remark`;

                                    //     const levelElement = document.getElementById(elementID);
                                    //     const remarkTextarea = document.getElementById(feedbckelement);

                                    //     if (remarkTextarea) {
                                    //         remarkTextarea.value = item.feedback;
                                    //         remarkTextarea.style.display = 'block'; // optional: show if hidden
                                    //     } else {
                                    //         console.warn(`Textarea not found for criterion ${item.criterionid}`);
                                    //     }

                                    //     if (levelElement) {
                                    //         levelElement.click();
                                    //     } else {
                                    //         console.warn(`Element with ID '${elementID}' not found.`);
                                    //     }
                                    // });

                                    // const editorDiv = document.getElementById('id_assignfeedbackcomments_editoreditable');
                                    // if (editorDiv) {
                                    //     editorDiv.focus(); // Simulate focus
                                    //     editorDiv.click(); // Optional
                                    //     editorDiv.innerHTML = data.feedback;
                                    //     editorDiv.dispatchEvent(new Event('input', {bubbles: true})); // Notify Atto of change
                                    // }
                                    // $("#id_grade").val(data.grade);

                                }
                            }
                    },
                    error: function (err) {
                        alert('AJAX error: ' + err.statusText);
                    }
                });
            });
        },

    };

    function getURLParameter(name, url) {
        return (
                decodeURIComponent(
                        (new RegExp("[?|&]" + name + "=" + "([^&;]+?)(&|#|;|$)").exec(
                                url
                                ) || [null, ""])[1].replace(/\+/g, "%20")
                        ) || null
                );
    }
    
});
