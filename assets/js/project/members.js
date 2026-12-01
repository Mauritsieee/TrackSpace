jQuery(function($) {
    window.MembersManager = {
        list: function(projectId, callback) {
            $.ajax({
                url: ts_url('/api/members/list.php'),
                type: 'GET',
                data: { project_id: projectId },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        callback(null, response.members);
                    } else {
                        callback(response.message);
                    }
                },
                error: function() {
                    callback(ts_translate('Error loading members'));
                }
            });
        },

        create: function($form, callback) {
            $.ajax({
                url: ts_url('/api/members/create.php'),
                type: 'POST',
                data: $form.serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        callback(null, response);
                    } else {
                        callback(response.message);
                    }
                },
                error: function() {
                    callback(ts_translate('Error creating member'));
                }
            });
        },

        delete: function(id, callback) {
            $.ajax({
                url: ts_url('/api/members/delete.php'),
                type: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        callback(null, response);
                    } else {
                        callback(response.message);
                    }
                },
                error: function() {
                    callback(ts_translate('Error deleting member'));
                }
            });
        }
    };
});

