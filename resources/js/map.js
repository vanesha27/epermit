// CONSTANTS
const ORIGINAL_WIDTH = 1600;
const ORIGINAL_HEIGHT = 1200;

// Handle image loading error
function handleImageError() {
    document.querySelector(".loading-message").innerHTML =
        'ERROR: Could not load floor map image.<br>Check path: {{ asset("assets/lantai_1.jpg") }}';
}

// Get natural image dimensions
function getNaturalImageDimensions(img) {
    return {
        width: img.naturalWidth || ORIGINAL_WIDTH,
        height: img.naturalHeight || ORIGINAL_HEIGHT,
    };
}

// Calculate scaling factors
function calculateScalingFactors(img) {
    const natural = getNaturalImageDimensions(img);
    const displayWidth = img.offsetWidth;
    const displayHeight = img.offsetHeight;

    return {
        x: displayWidth / natural.width,
        y: displayHeight / natural.height,
        naturalWidth: natural.width,
        naturalHeight: natural.height,
        displayWidth: displayWidth,
        displayHeight: displayHeight,
    };
}

// Initialize the map
function initMap() {
    document.querySelector(".loading-message").style.display = "none";
    updateSVGDimensions();
    getActiveAreas();
}

// Update SVG dimensions
function updateSVGDimensions() {
    const svg = document.getElementById("mapOverlay");
    const img = document.getElementById("floorMap");

    if (svg && img) {
        svg.setAttribute("width", img.offsetWidth);
        svg.setAttribute("height", img.offsetHeight);
    }
}

// Fetch active areas from API
async function getActiveAreas() {
    try {
        const response = await fetch("/api/permits/active");

        if (!response.ok) {
            throw new Error(`API returned status: ${response.status}`);
        }

        const activeAreas = await response.json();
        highlightActiveAreas(activeAreas);
    } catch (error) {
        console.error("Failed to fetch active areas:", error);
        document.querySelector(".loading-message").innerHTML =
            "ERROR: Could not fetch active areas.";
        document.querySelector(".loading-message").style.display = "block";
    }
}

// Highlight active areas
function highlightActiveAreas(activeAreas) {
    const svg = document.getElementById("mapOverlay");
    const allAreas = document.querySelectorAll('map[name="image-map"] area');
    const img = document.getElementById("floorMap");

    // Hapus elemen SVG yang ada
    while (svg.firstChild) {
        svg.removeChild(svg.firstChild);
    }

    // Ambil faktor skala gambar
    const scaling = calculateScalingFactors(img);
    const svgNS = "http://www.w3.org/2000/svg";

    // Hapus event listener lama pada area sebelum menambahkan yang baru
    allAreas.forEach((area) => {
        const newArea = area.cloneNode(true);
        area.parentNode.replaceChild(newArea, area);
    });

   // Tambahkan tooltip div jika belum ada
let tooltip = document.getElementById("tooltip");
if (!tooltip) {
    tooltip = document.createElement("div");
    tooltip.id = "tooltip";
    tooltip.className =
        "absolute z-50 invisible px-3 py-2 text-sm font-medium text-white bg-gray-900 rounded-lg shadow-lg transition-opacity duration-200 pointer-events-none";
    tooltip.innerHTML = `<span id="tooltip-text"></span>`;
    document.body.appendChild(tooltip);
}
const tooltipText = document.getElementById("tooltip-text");

// Fungsi untuk mengatur posisi tooltip agar tidak keluar layar
function setTooltipPosition(x, y) {
    const tooltipRect = tooltip.getBoundingClientRect();
    const padding = 10; // Jarak dari tepi layar
    let left = x + 15; // Posisi default (kanan mouse)
    let top = y - tooltipRect.height - 10; // Posisi default (atas mouse)

    // Cek batas kanan
    if (left + tooltipRect.width + padding > window.innerWidth) {
        left = x - tooltipRect.width - 15;
    }

    // Cek batas atas
    if (top < padding) {
        top = y + 15;
    }

    tooltip.style.left = `${left}px`;
    tooltip.style.top = `${top}px`;
}

activeAreas.forEach((permit) => {
    const areas = Array.from(allAreas).filter(
        (a) =>
            a.getAttribute("alt") === permit.area ||
            a.getAttribute("title") === permit.area,
    );

    if (areas.length === 0) return;

    areas.forEach((area) => {
        const shape = area.getAttribute("shape");
        const coordsStr = area.getAttribute("coords");
        const coords = coordsStr.split(",").map(Number);

        if (shape === "poly") {
            const polygon = document.createElementNS(svgNS, "polygon");

            let points = "";
            for (let i = 0; i < coords.length; i += 2) {
                const scaledX = Math.round(coords[i] * scaling.x);
                const scaledY = Math.round(coords[i + 1] * scaling.y);
                points += scaledX + "," + scaledY + " ";
            }

            polygon.setAttribute("points", points.trim());
            polygon.setAttribute("class", "active-area");
            polygon.setAttribute("data-area", permit.area);
            polygon.style.cursor = "pointer";

            // Event listener untuk tooltip
            polygon.addEventListener("mousemove", function (event) {
                tooltipText.innerHTML = `
                    <strong>Kontraktor:</strong> ${permit.nama_kontraktor}<br>
                    <strong>Aktivitas:</strong> ${permit.aktivitas}<br>
                    <strong>Area:</strong> ${permit.area}<br>
                    <strong>Durasi:</strong> ${permit.durasi_pekerjaan} hari<br>
                `;
                setTooltipPosition(event.pageX, event.pageY);
                tooltip.classList.remove("invisible");
            });

            polygon.addEventListener("mouseleave", function () {
                tooltip.classList.add("invisible");
            });

            svg.appendChild(polygon);
        }
    });
});

}

// Update overlay when resized
function updateOverlay() {
    updateSVGDimensions();
    getActiveAreas();
}

// Add throttled resize handler
let resizeTimeout;
window.addEventListener("resize", function () {
    if (resizeTimeout) {
        clearTimeout(resizeTimeout);
    }

    resizeTimeout = setTimeout(function () {
        updateOverlay();
    }, 100);
});

// Add mutation observer to detect changes to the image size
function setupImageObserver() {
    const img = document.getElementById("floorMap");
    if (!img) return;

    const observer = new ResizeObserver(() => {
        updateOverlay();
    });

    observer.observe(img);
}

// Initialize when DOM is ready
document.addEventListener("DOMContentLoaded", function () {
    const img = document.getElementById("floorMap");
    if (img.complete) {
        initMap();
    }

    setupImageObserver();
});