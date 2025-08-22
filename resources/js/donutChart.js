document.addEventListener("DOMContentLoaded", function () {
    // First Chart: Status Permit
    const permitChartContainer = document.getElementById("donut-chart");
    if (permitChartContainer && typeof ApexCharts !== "undefined") {
        const permitChart = new ApexCharts(permitChartContainer, {
            series: [chartData.pending, chartData.approved, chartData.rejected],
            colors: ["#dbab20", "#4dbf70", "#ff1300"],
            chart: {
                height: 320,
                type: "donut",
            },
            labels: ["Pending", "Approved", "Rejected"],
            plotOptions: {
                pie: {
                    donut: {
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: "Total",
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                },
                            },
                        },
                    },
                },
            },
            legend: {
                position: "bottom",
            },
        });
        permitChart.render();
    }

    // Second Chart: Work Status
    const workStatusChartContainer = document.getElementById("work-donut-chart");
    if (workStatusChartContainer && typeof ApexCharts !== "undefined") {
        const workStatusChart = new ApexCharts(workStatusChartContainer, {
            series: [chartData.onProgress, chartData.doneWork],
            colors: ["#ff6400", "#8bc34a"],
            chart: {
                height: 320,
                type: "donut",
            },
            labels: ["On-Progress", "Done"],
            plotOptions: {
                pie: {
                    donut: {
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: "Total",
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                },
                            },
                        },
                    },
                },
            },
            legend: {
                position: "bottom",
            },
        });
        workStatusChart.render();
    }
});
