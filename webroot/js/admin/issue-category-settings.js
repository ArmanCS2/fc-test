$(function () {
    loadCategoryRoles();

    $('#save-category-roles').on('click', function (e) {
        e.preventDefault();
        var loading = Ladda.create(this);
        loading.start();
        saveCategoryRoles(loading);
    });
});

function loadCategoryRoles() {
    loadingOverlay('start');
    $.ajax({
        type: 'POST',
        url: BASE_URL + 'issuecategories/adminRoleData',
        dataType: 'json',
        success: function (response) {
            if (response.status === 'success') {
                renderCategoryTable(response.data.categories, response.data.roles);
            } else {
                showMsg(response.message || 'Could not load categories.', 'warning');
            }
        },
        error: function () {
            showMsg('Could not load categories.', 'danger');
        }
    }).always(function () {
        loadingOverlay('end');
    });
}

function renderCategoryTable(categories, roles) {
    if (!categories || !categories.length) {
        $('#category-roles-table').html('<p class="text-muted">No categories found.</p>');
        return;
    }

    var html = '<table class="table table-bordered table-striped" id="issue-category-table">';
    html += '<thead><tr><th>#</th><th>Name</th>';
    for (var r = 0; r < roles.length; r++) {
        html += '<th>' + roles[r].name + '</th>';
    }
    html += '</tr></thead><tbody>';

    for (var i = 0; i < categories.length; i++) {
        var cat = categories[i];
        var assigned = (cat.user_role || '').split(',').map(function (s) { return s.trim(); });
        html += '<tr data-id="' + cat.id + '">';
        html += '<td>' + cat.id + '</td>';
        html += '<td>' + cat.name + '</td>';
        for (var j = 0; j < roles.length; j++) {
            var roleName = roles[j].name;
            var checked = assigned.indexOf(roleName) !== -1 ? ' checked' : '';
            html += '<td class="text-center"><input type="checkbox" class="role-check" value="' + roleName + '"' + checked + '></td>';
        }
        html += '</tr>';
    }

    html += '</tbody></table>';
    $('#category-roles-table').html(html);
}

function saveCategoryRoles(loading) {
    var payload = {};
    $('#issue-category-table tbody tr').each(function () {
        var id = $(this).data('id');
        var roles = [];
        $(this).find('.role-check:checked').each(function () {
            roles.push($(this).val());
        });
        payload[id] = roles.join(',');
    });

    $.ajax({
        type: 'POST',
        url: BASE_URL + 'issuecategories/saveAdminRoles',
        dataType: 'json',
        data: { roles: payload },
        success: function (response) {
            if (response.status === 'success') {
                showMsg(response.message || 'Saved.', 'success');
                loadCategoryRoles();
            } else {
                showMsg(response.message || 'Save failed.', 'warning');
            }
        },
        error: function () {
            showMsg('Save failed.', 'danger');
        }
    }).always(function () {
        loading.stop();
    });
}

function showMsg(text, type) {
    $('#category-roles-msg').html('<p class="alert alert-' + type + '">' + text + '</p>');
}
