$(function() {
    $('#addevent').submit(function( event ) {
        event.preventDefault();
        var thisForm = this;
        beforeSubmit(function () {
            thisForm.submit();
        })
    });
});
function beforeSubmit(callback){
    var eventName = $('#uploadgpck').val();

    var basename = eventName.replace(/\\/g,'/').replace(/.*\//, '');
    var nameSplit = basename.split('.');
    var file_ext = nameSplit[1].toLowerCase();
    var file_name = nameSplit[0];

    if(file_ext !== 'gpack'){
        bootbox.alert('you can upload only .gpack files');
        return;
    }

    $.ajax({
        type: "GET",
        url: BASE_URL + "events/versionCheck/" + file_name,
        dataType: "json",
        success: function (response) {
            if(response.status === 'success') {
                if (response.data.found === true)
                    bootbox.confirm('Event alredy exist do you want to overwrite?', function (result) {
                        if (result)
                            callback();
                        console.log(response);
                    });
                else
                    callback();
            }
            else
                bootbox.alert('failed to verify file try again.');
        }
    });
}