jQuery(function($) {
    const $canvas = $('#project-priority-canvas');
    if (!$canvas.length) return;

    const projectId = new URLSearchParams(window.location.search).get('id');
    let chart;

    function loadChart() {
        $.ajax({
            url: ts_url('/api/dashboard/task-priorities.php'),
            type: 'GET',
            data: { project_id: projectId },
            dataType: 'json'
        }).done(function(response) {
            if (!response.success || !Array.isArray(response.priorities)) {
                return;
            }

            if (chart) {
                chart.destroy();
            }

            chart = new Chart($canvas, {
                type: 'doughnut',
                data: {
                    labels: response.priorities.map(priority => priority.name),
                    datasets: [{
                        data: response.priorities.map(priority => Number(priority.task_count)),
                        backgroundColor: response.priorities.map(priority => priority.color),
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
