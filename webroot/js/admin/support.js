var fc = fc || {};
/**
 * Issue state
 * 0 Waiting for response
 * 1 Read by administrator
 * 2 Answered by administrator
 * 3 Solved
 * 4 Closed
 * 5 Deleted
 */
$(function () {

    getIssues();

    $('#reply-btn').on('click', function (e) {
        var loading = Ladda.create(this);
        loading.start();
        replyIssue(loading);
        e.preventDefault();
    });

    $('#change-ticket-status').on('click', function (e) {
        var loading = Ladda.create(this);
        loading.start();
        changeTicketStatus(loading);
        e.preventDefault();
    });

});


function getIssues() {

    $.ajax({
        type: "POST",
        url: BASE_URL + "issues/getAllIssues",
        dataType: "json",
        success: function (response) {
            if (response.status == 'success') {

                $('#issues').show();
                $('#issue-table').html('');

                var issue = response.data;
                if (issue && issue.length > 0) {
                    showIssueTable(issue);
                    var table = $('#issuetable').DataTable();
                    $('#issuetable tbody').on('click', 'tr', function (event) {
                        var data = table.row(this).data();
                        getIssueReplies(event, data.id);
                        fc.issueId = data.id || false;
                    });
                } else {
                    $('#issue-table').html('<p class="text-muted">No tickets found.</p>');
                }

            } else if (response.message) {
                $('#issue-table').html('<p class="alert alert-warning">' + response.message + '</p>');
            }
        },
        error: function () {
            $('#issue-table').html('<p class="alert alert-danger">Could not load tickets.</p>');
        }
    });
}

function showIssueTable(issue) {

    $('#issue-table').html('<table cellpadding="0" cellspacing="0" border="0" class="display" id="issuetable" width="95%"></table>');

    var _firstIssue = issue[0];
    var _colomnTemp = [];
    for (var i in _firstIssue) {
        _colomnTemp.push({'data': i, title: i});
    }

    var num = 0;
    for (var i in issue) {
        issue[i] = $.extend({}, {row: ++num}, issue[i]);
    }
    _colomnTemp.unshift({data: 'row', title: "#"});

    var table = $('#issuetable').DataTable({
        "data": issue,
        "columns": _colomnTemp,
        "columnDefs": [
            {"width": "5%", "targets": [0]}
        ],
        responsive: true
    });

    var column = table.column(1);
    column.visible(false);
}

function getIssueReplies(e, issueid) {
    loadingOverlay('start');
    $.ajax({
        type: "POST",
        url: BASE_URL + "issues/getIssue",
        dataType: "json",
        data: {'issueId': issueid},
        success: function (response) {
            if (response.status == 'success' && response.data) {
                showIssueReplies(response.data);
            }
        }
    }).always(function () {
        loadingOverlay('end');
    });
}


function getTicketText(data) {
    var parts = [];
    if (data.Issue && data.Issue.subject) {
        parts.push(data.Issue.subject);
    }
    if (data.Issue && data.Issue.content) {
        parts.push(data.Issue.content);
    }
    if (data.Issuetrack && data.Issuetrack.length) {
        for (var i = 0; i < data.Issuetrack.length; i++) {
            if (data.Issuetrack[i].content) {
                parts.push(data.Issuetrack[i].content);
            }
        }
    }
    return parts.join('\n\n') || '-';
}


function showIssueReplies(data) {

    $('#ticketinfobox').fadeIn();
    $('#ticketcontent span').text(getTicketText(data));
    $('#replycontent').val('');

    var _replies = [];

    for (var i in data.Issuetrack) {

        var d = new Date(parseInt(data.Issuetrack[i].date) * 1000);
        data.Issuetrack[i].date = d.getJalaliFullYear() + '/' + d.getJalaliMonth() + '/' + d.getJalaliDate() + '-' + d.getHours() + ':' + d.getMinutes() + ':' + d.getSeconds();

        var teamname = (data.Issuetrack[i].User && data.Issuetrack[i].User.teamname) ? data.Issuetrack[i].User.teamname : '-';

        _replies[i] = '<div class="form-group">' +
            '<label class="control-label col-sm-2 label-title-narrow label-success">' + teamname + '</label>' +
            '<label class="control-label col-sm-2 label-title-narrow label-success">At date </label>' +
            '<label class="control-label col-sm-2 label-title-narrow label-success">' + data.Issuetrack[i].date + ' </label>' +
            '<div class="col-sm-12">' +
            '<label class="control-label"><span class="text">' + data.Issuetrack[i].content + '</span></label>' +
            '</div>' +
            '</div>';
    }

    $('#replies').html(_replies.join(''));

    $('#assetchange').hide();
    if (data.Issue && data.Issue.issuecategory_id == 6) {
        $('#assetchange').fadeIn();
        $('#teamname').val(data.Issue.teamname || '');
        if (typeof data.Issue.userstate !== 'undefined') {
            $('#user-state').val(String(data.Issue.userstate));
        }
    }
}


function replyIssue(loading) {

    var id = fc.issueId;
    var replycontent = $('#replycontent').val();

    var tsend = 'issueId=' + id +
        '&replycontent=' + encodeURIComponent(replycontent) +
        '&state=2';

    $.ajax({
        type: "POST",
        url: BASE_URL + "issuetracks/saveReply",
        dataType: "json",
        data: tsend,
        success: function () {
            getIssueReplies({}, id);
            getIssues();
        }
    }).always(function () {
        loading.stop();
    });
}


function changeTicketStatus(loading) {

    var id = fc.issueId;
    var priority = $('#priority').val();
    var state = $('#ticket-state').val();

    var tsend = 'issueId=' + id +
        '&priority=' + priority +
        '&state=' + state;

    $.ajax({
        type: "POST",
        url: BASE_URL + "issues/changeTicketStatus",
        dataType: "json",
        data: tsend,
        success: function () {
            getIssues();
        }
    }).always(function () {
        loading.stop();
    });
}
