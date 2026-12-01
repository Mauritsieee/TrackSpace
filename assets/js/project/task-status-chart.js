jQuery(function($) {
    const $canvas = $('#project-status-canvas');
    if (!$canvas.length) return;

    const projectId = new URLSearchParams(window.location.search).get('id');
    let chart;

    function loadChart() {
        $.ajax({
            url: ts_url('/api/dashboard/task-statuses.php'),
            type: 'GET',
            data: { project_id: projectId },
            dataType: 'json'
        }).done(function(response) {
            if (!response.success || !Array.isArray(response.statuses)) {
                return;
            }

            if (chart) {
                chart.destroy();
            }

            chart = new Chart($canvas, {
                type: 'doughnut',
                data: {
                    labels: response.statuses.map(status => status.name),
                    datasets: [{
                        data: response.statuses.map(status => Number(status.task_count)),
                        backgroundColor: response.statuses.map(status => status.color),
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    cutout: '72%',
                    plugins: { legend: { display: false } }
                }
            });
        });
    }

    loadChart();
});
