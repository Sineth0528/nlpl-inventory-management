$(document).ready(function () {
    showGraph();
    showpendingjobs();
    showstockitem();
});

const showGraph = () => {
    {
        $.post("charts/chart_jobs.php", function (data) {
            console.log(data);
            var month_name = [];
            var count = [];

            for (var i in data) {
                month_name.push(data[i].month_name);
                count.push(data[i].count);
            }

            var chartdata = {
                labels: month_name,
                datasets: [{
                    label: 'Complete Jobs',
                    data: count,
                    backgroundColor: [
                        'rgba(255, 0, 0, 0.2)',
                        'rgba(255, 127, 0, 0.2)',
                        'rgba(255, 255, 0, 0.2)',
                        'rgba(127, 255, 0, 0.2)',
                        'rgba(0, 255, 0, 0.2)',
                        'rgba(0, 255, 127, 0.2)',
                        'rgba(0, 255, 255, 0.2)',
                        'rgba(0, 127, 255, 0.2)',
                        'rgba(0, 0, 255, 0.2)',
                        'rgba(127, 0, 255, 0.2)',
                        'rgba(255, 0, 255, 0.2)',
                        'rgba(255, 0, 127, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 0, 0)',
                        'rgba(255, 127, 0)',
                        'rgba(255, 255, 0)',
                        'rgba(127, 255, 0)',
                        'rgba(0, 255, 0)',
                        'rgba(0, 255, 127)',
                        'rgba(0, 255, 255)',
                        'rgba(0, 127, 255)',
                        'rgba(0, 0, 255)',
                        'rgba(127, 0, 255)',
                        'rgba(255, 0, 255)',
                        'rgba(255, 0, 127)'
                    ],
                    borderWidth: 1
                }]
            };

            var graphTarget = $("#graph");

            var barGraph = new Chart(graphTarget, {
                type: 'bar',
                data: chartdata,
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                },
            });
        });
    }
}

const showpendingjobs = () => {
    {
        $.post("charts/chart_jobs_pending.php", function (data) {
            console.log(data);
            var month_name = [];
            var count = [];

            for (var i in data) {
                month_name.push(data[i].month_name);
                count.push(data[i].count);
            }

            var chartdata = {
                labels: month_name,
                datasets: [{
                    label: 'Pending Jobs',
                    data: count,
                    backgroundColor: [
                        'rgba(255, 0, 0, 0.2)',
                        'rgba(255, 127, 0, 0.2)',
                        'rgba(255, 255, 0, 0.2)',
                        'rgba(127, 255, 0, 0.2)',
                        'rgba(0, 255, 0, 0.2)',
                        'rgba(0, 255, 127, 0.2)',
                        'rgba(0, 255, 255, 0.2)',
                        'rgba(0, 127, 255, 0.2)',
                        'rgba(0, 0, 255, 0.2)',
                        'rgba(127, 0, 255, 0.2)',
                        'rgba(255, 0, 255, 0.2)',
                        'rgba(255, 0, 127, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 0, 0)',
                        'rgba(255, 127, 0)',
                        'rgba(255, 255, 0)',
                        'rgba(127, 255, 0)',
                        'rgba(0, 255, 0)',
                        'rgba(0, 255, 127)',
                        'rgba(0, 255, 255)',
                        'rgba(0, 127, 255)',
                        'rgba(0, 0, 255)',
                        'rgba(127, 0, 255)',
                        'rgba(255, 0, 255)',
                        'rgba(255, 0, 127)'
                    ],
                    borderWidth: 1
                }]
            };

            var graphTarget = $("#pendingjobs");

            var barGraph = new Chart(graphTarget, {
                type: 'bar',
                data: chartdata,
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                },
            });
        });
    }
}

const showstockitem = () => {
    {
        $.post("charts/item_stock.php", function (data) {
            console.log(data);
            var cat = [];
            var count = [];

            for (var i in data) {
                cat.push(data[i].cat);
                count.push(data[i].count);
            }

            var chartdata = {
                labels: cat,
                datasets: [{
                    label: 'IM',
                    data: count,
                    backgroundColor: [
                        'rgba(255, 0, 0, 0.3)',
                        'rgba(255, 127, 0, 0.3)',
                        'rgba(255, 255, 0, 0.3)',
                        'rgba(127, 255, 0, 0.3)',
                        'rgba(0, 255, 0, 0.3)',
                        'rgba(0, 255, 127, 0.3)',
                        'rgba(0, 255, 255, 0.3)',
                        'rgba(0, 127, 255, 0.3)',
                        'rgba(0, 0, 255, 0.3)',
                        'rgba(127, 0, 255, 0.3)',
                        'rgba(255, 0, 255, 0.3)',
                        'rgba(255, 0, 127, 0.3)'
                    ],
                    hoverOffset: 4,
                    weight: 6
                }]
            };

            var graphTarget = $("#itemstock");

            var barGraph = new Chart(graphTarget, {
                type: 'bar',
                data: chartdata,
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                },
            });
        });
    }
}