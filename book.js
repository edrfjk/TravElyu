document.addEventListener("DOMContentLoaded", function () {
    const totalCostDisplay = document.getElementById("totalCost");
    const tripDuration = document.getElementById("tripDuration");
    const numPersons = document.getElementById("numPersons");
    const region = document.getElementById("region");
    const bookingForm = document.getElementById("bookingForm");

    const prices = {
        beaches: {
            "San Juan Beach": 1500,
            "Nalinac Beach": 1000,
            "Pebble Beach": 800,
            "Darigayos Beach": 1200,
            "Canaoay Beach": 900
        },
        nature: {
            "Tangadan Falls": 2500,
            "Immuki Island": 1500,
            "Man-Made Forest": 800,
            "Intake River": 1000,
            "Pugad Pugo Adventure": 3000
        },
        hotels: {
            "Thunderbird Resort": 12000,
            "Aureo La Union": 8000,
            "Awesome Hotel": 6000,
            "Vessel Hostel": 3000,
            "The Escape": 4000
        },
        culture: {
            "Ma-Cho Temple": 800,
            "Pindangan Ruins": 500,
            "Baluarte Watch Tower": 500,
            "San Juan Church": 400,
            "Bacsil Ridge": 800
        }
    };

    const transportCostPerPerson = {
        "NCR": 1500,
        "Luzon": 1000,
        "Visayas": 5000,
        "Mindanao": 10000
    };

    function generateOptions(category, containerId) {
        const container = document.getElementById(containerId);
        container.innerHTML = "";
        Object.entries(prices[category]).forEach(([name, price]) => {
            container.innerHTML += `
                <label>
                    <input type="checkbox" class="destinationCheckbox" data-category="${category}" value="${price}" data-name="${name}">
                    ${name} - ₱${price}
                </label><br>`;
        });
    }

    function getSelectionLimits() {
        const days = parseInt(tripDuration.value);
        return {
            beaches: days === 1 ? 1 : days === 2 ? 3 : 5,
            nature: days === 1 ? 1 : days === 2 ? 3 : 5,
            hotels: days === 1 ? 0 : days === 2 ? 1 : 2,
            culture: days === 1 ? 2 : days === 2 ? 3 : 5
        };
    }

    function validateSelection() {
        const limits = getSelectionLimits();
        document.querySelectorAll(".destinationCheckbox").forEach(checkbox => {
            const category = checkbox.getAttribute("data-category");
            const selected = document.querySelectorAll(`.destinationCheckbox[data-category="${category}"]:checked`);

            if (selected.length > limits[category]) {
                alert(`You can only select up to ${limits[category]} from ${category}.`);
                checkbox.checked = false;
            }
        });
        updateCost();
    }

    function updateCost() {
        let total = 0;
        let days = parseInt(tripDuration.value);
        let travelers = parseInt(numPersons.value);
        let regionValue = region.value;

        document.querySelectorAll(".destinationCheckbox:checked").forEach(checkbox => {
            total += parseInt(checkbox.value);
        });

        total *= days;
        total += transportCostPerPerson[regionValue] * travelers;

        totalCostDisplay.innerText = `₱${total.toLocaleString()}`;
    }

    function setupListeners() {
        tripDuration.addEventListener("change", updateCost);
        numPersons.addEventListener("change", updateCost);
        region.addEventListener("change", updateCost);
        document.addEventListener("change", validateSelection);
    }

    function initialize() {
        generateOptions("beaches", "beachOptions");
        generateOptions("nature", "natureOptions");
        generateOptions("hotels", "hotelOptions");
        generateOptions("culture", "cultureOptions");
        setupListeners();
    }

    initialize();

    // Booking Submission
    bookingForm.addEventListener("submit", function (event) {
        event.preventDefault();

        // Gather selected spots
        let selectedSpots = [];
        document.querySelectorAll(".destinationCheckbox:checked").forEach(checkbox => {
            selectedSpots.push(checkbox.getAttribute("data-name"));
        });

        // Validate form before sending
        if (!tripDuration.value || !numPersons.value || !region.value || selectedSpots.length === 0) {
            alert("Please fill out all fields and select at least one destination.");
            return;
        }

        // Prepare data for backend
        let bookingData = {
            num_persons: numPersons.value,
            travel_date: document.getElementById("travelDate").value,
            num_days: tripDuration.value,
            region: region.value,
            selected_spots: selectedSpots,
            total_cost: parseFloat(totalCostDisplay.innerText.replace(/[^\d.]/g, "")) // Remove currency symbol
        };

        // Send booking data
        fetch("save_booking.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(bookingData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert("Booking successful! Check your inbox for confirmation.");
                document.getElementById("confirmationPopup").style.display = "block";
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("An error occurred while booking. Please try again.");
        });
    });

});

// Close booking confirmation popup
function closePopup() {
    document.getElementById("confirmationPopup").style.display = "none";
}
