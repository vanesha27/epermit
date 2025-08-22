const options = {
    xaxis: {
        categories: lineChartCategories, // Kategori bulan-tahun
        labels: {
            style: {
                fontFamily: "Inter, sans-serif",
                cssClass:
                    "text-xs font-normal fill-gray-500 dark:fill-gray-400",
            },
        },
    },
    yaxis: {
        tickAmount: 4,
        labels: {
            formatter: function (value) {
                return Math.round(value); // Membulatkan nilai
            },
            style: {
                fontFamily: "Inter, sans-serif",
                cssClass:
                    "text-xs font-normal fill-gray-500 dark:fill-gray-400",
            },
        },
    },
    series: lineChartData, // Data untuk grafik
    chart: {
        type: "line", // Tipe grafik garis
        height: 350,
        zoom: {
            enabled: true, // Mengaktifkan zoom
        },
    },
    stroke: {
        width: 2, // Ketebalan garis
        curve: "smooth", // Garis halus
    },
    grid: {
        show: true, // Tampilkan grid
        borderColor: "#E5E7EB", // Warna garis grid
        strokeDashArray: 4, // Pola garis putus-putus
    },
    tooltip: {
        shared: true, // Tooltip untuk semua garis
        intersect: false, // Tidak hanya pada titik yang di-klik
    },
    colors: lineChartData.map((data) => data.color), // Warna garis sesuai dengan warna yang dikirim
    legend: {
        show: true, // Tampilkan legenda
        position: "top", // Posisi legenda di atas
        labels: {
            colors: "#6B7280", // Warna teks legenda
        },
    },
};

if (
    document.getElementById("labels-chart") &&
    typeof ApexCharts !== "undefined"
) {
    const chart = new ApexCharts(
        document.getElementById("labels-chart"),
        options,
    );
    chart.render();
}
