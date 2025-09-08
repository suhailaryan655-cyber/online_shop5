        const emailInput = document.getElementById('email');
        const suggestionsDiv = document.getElementById('suggestions');

        // Load previously entered emails from local storage
        const storedEmails = JSON.parse(localStorage.getItem('storedEmails')) || [];

        // Function to show email suggestions
        function showSuggestions() {
            const input = emailInput.value.toLowerCase();
            suggestionsDiv.innerHTML = '';

            // Filter stored emails based on user input
            storedEmails.forEach(email => {
                if (email.toLowerCase().startsWith(input) && input) {
                    const suggestion = document.createElement('div');
                    suggestion.textContent = email;
                    suggestion.classList.add('suggestion');
                    suggestion.onclick = () => {
                        emailInput.value = email; // Set input value to the suggestion
                        suggestionsDiv.innerHTML = ''; // Clear suggestions
                    };
                    suggestionsDiv.appendChild(suggestion);
                }
            });
        }

        // Event listener for input to show suggestions
        emailInput.addEventListener('input', showSuggestions);

        // Save email to local storage when user leaves the input field
        emailInput.addEventListener('blur', () => {
            const email = emailInput.value.trim();
            if (email && !storedEmails.includes(email)) {
                storedEmails.push(email);
                localStorage.setItem('storedEmails', JSON.stringify(storedEmails));
            }
        });

        // Optional: Load the last entered email when the page loads
        window.onload = () => {
            const lastEmail = storedEmails[storedEmails.length - 1];
            if (lastEmail) {
                emailInput.value = lastEmail;
            }
        };
