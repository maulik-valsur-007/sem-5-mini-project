const cities = [
    "Mumbai",
    "Delhi",
    "Dubai",
    "London",
	"Ahmedabad",
    "Bengaluru",
    "Chennai",
    "Hyderabad",
    "Kolkata",
    "Singapore",
    "Bangkok",
    "Jaipur",
    "Goa",
    "Kathmandu",
    "Paris",
    "Muscat",
    "Kuala Lumpur",
    "Tokyo",
    "Seoul"
	
];

function createAutocomplete(inputId, suggestionsId) {

    const input = document.getElementById(inputId);
    const suggestions = document.getElementById(suggestionsId);

    if (!input || !suggestions) {
        return;const cities = [
    "Ahmedabad",
    "Bengaluru",
    "Chennai",
    "Hyderabad",
    "Kolkata",
    "Singapore",
    "Bangkok",
    "Jaipur",
    "Goa",
    "Dubai",
    "Kathmandu",
    "Paris",
    "Muscat",
    "Kuala Lumpur",
    "Tokyo",
    "Seoul"
];
    }

    input.addEventListener("input", function () {

        const value = input.value.trim().toLowerCase();

        suggestions.innerHTML = "";

        if (value === "") {
            suggestions.style.display = "none";
            return;
        }

        const filteredCities = cities.filter(city =>
            city.toLowerCase().includes(value)
        );

        if (filteredCities.length === 0) {
            suggestions.style.display = "none";
            return;
        }

        filteredCities.forEach(city => {

            const item = document.createElement("div");

            item.className = "suggestion-item";

            item.innerHTML = `
                <i class="fa-solid fa-location-dot"></i>
                <span>${city}</span>
            `;

            item.addEventListener("click", function () {

                input.value = city;

                suggestions.innerHTML = "";

                suggestions.style.display = "none";

            });

            suggestions.appendChild(item);

        });

        suggestions.style.display = "block";

    });


    document.addEventListener("click", function (event) {

        if (
            !input.contains(event.target) &&
            !suggestions.contains(event.target)
        ) {

            suggestions.style.display = "none";

        }

    });

}


createAutocomplete(
    "departure",
    "departureSuggestions"
);


createAutocomplete(
    "destination",
    "destinationSuggestions"
);