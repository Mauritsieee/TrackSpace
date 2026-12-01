jQuery(document).ready(function($) {
    const projectId = new URLSearchParams(window.location.search).get('id');
    let currentMembers = [];

    function loadUsers() {
        $.get(ts_url('/api/users/list.php'), function(response) {
            if (response.success) {
                const $select = $('#memberUser');
                $select.html('');
                
                // Get IDs of current members and current user
                const memberIds = currentMembers.map(m => m.id);
                
                // Filter out current members and current user
                const availableUsers = response.users.filter(user => 
                    !memberIds.includes(user.id) && user.id !== window.currentUserId
                );
                
                if (availableUsers.length === 0) {
                    $select.append(`<option>${ts_translate('No users available')}</option>`);
                    $select.prop('disabled', true);
                    return;
                }
                
                $select.prop('disabled', false);
                availableUsers.forEach(function(user) {
                    $select.append(`<option value="${user.id}">${user.name}</option>`);
                });
            }
        });
    }

    function loadMembers() {
        MembersManager.list(projectId, function(err, members) {
            if (err) {
                ts_alert(err, 'danger');
                return;
            }

            currentMembers = members || [];
            
            const $tbody = $('#project-members-tbody');
            $tbody.html('');

            if (!members || members.length === 0) {
                $tbody.append($('<tr><td colspan="3" style="text-align: center; color: #999;"></td></tr>').find('td').text(ts_translate('No members yet')).end());
            } else {
                members.forEach(function(member) {
                    const $row = $('<tr>').append(
                        $('<td>').text(member.name),
                        $('<td>').text(member.member_since),
                        $('<td>').append(
                            $('<button>').addClass('btn-outline').attr('data-member-id', member.id).append(ts_icon('trash'))
                        )
                    );

                    $tbody.append($row);

                    $row.find('button').on('click', function(e) {
                        e.preventDefault();
                        const id = $(this).data('member-id');
                        ts_confirm(ts_translate('Are you sure you want to remove this member?'), ts_translate('Remove'), ts_translate('Cancel')).then(function(confirmed) {
                            if (confirmed) {
                                MembersManager.delete(id, function(err) {
                                    if (err) {
                                        ts_alert(err, 'danger');
                                    } else {
                                        ts_alert(ts_translate('Member removed'), 'success');
                                        loadMembers();
                                        loadUsers();
                                    }
                                });
                            }
                        });
                    });
                });
            }
            
            // Reload users after members are loaded
            loadUsers();
        });
    }

    $('#createMemberForm').on('submit', function(e) {
        e.preventDefault();

        const $form = $(this);
        const $submit = $form.find('[type="submit"]');

        $submit.prop('disabled', true);

        MembersManager.create($form, function(err) {
            $submit.prop('disabled', false);

            if (err) {
                ts_alert(err, 'danger');
            } else {
                ts_alert(ts_translate('Member added'), 'success');
                $form[0].reset();
                loadMembers();
            }
        });
    });

    if ($('#project-members-tbody').length > 0) {
        loadMembers();
    }
});
