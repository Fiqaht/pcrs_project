/**
 * AJAX Live Course Search
 * Sends a search query to search_courses.php as the user types.
 * Results appear in a dropdown WITHOUT refreshing the page.
 * Also filters the visible table rows in real-time.
 */

document.addEventListener('DOMContentLoaded', function () {

    const searchInput  = document.getElementById('courseSearch');
    const resultsBox   = document.getElementById('search-results');
    const tableBody    = document.querySelector('#courses-table tbody');

    if (!searchInput) return; // Exit if search input doesn't exist on the page

    let debounceTimer; // Timer to delay the AJAX call (avoid too many requests)

    searchInput.addEventListener('input', function () {
        const query = this.value.trim();

        // Clear the debounce timer on every keystroke
        clearTimeout(debounceTimer);

        // --- Real-time table row filtering (instant, no AJAX needed) ---
        // Hides rows that don't match the search query
        if (tableBody) {
            const rows = tableBody.querySelectorAll('tr');
            rows.forEach(function (row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query.toLowerCase()) ? '' : 'none';
            });
        }

        // If search input is empty, hide the dropdown
        if (query.length < 2) {
            resultsBox.innerHTML = '';
            resultsBox.classList.remove('show');
            return;
        }

        // Wait 300ms after the user stops typing before sending the AJAX request
        debounceTimer = setTimeout(function () {

            // Send GET request to the server-side search handler
            fetch('search_courses.php?q=' + encodeURIComponent(query))
                .then(function (response) {
                    return response.json(); // Parse JSON response
                })
                .then(function (data) {
                    resultsBox.innerHTML = ''; // Clear previous results

                    if (data.length === 0) {
                        // No results found
                        resultsBox.innerHTML = '<div class="search-result-item" style="color:var(--color-text-muted);">No courses found.</div>';
                    } else {
                        // Render each matching course as a clickable dropdown item
                        data.forEach(function (course) {
                            const item = document.createElement('div');
                            item.className = 'search-result-item';
                            item.innerHTML = `
                                <div class="code">${course.course_code}</div>
                                <div class="name">${course.course_name}</div>
                            `;
                            // Clicking a result fills the search input with the course code
                            item.addEventListener('click', function () {
                                searchInput.value = course.course_code;
                                resultsBox.classList.remove('show');

                                // Filter table to show only the clicked course
                                if (tableBody) {
                                    const rows = tableBody.querySelectorAll('tr');
                                    rows.forEach(function (row) {
                                        const text = row.textContent.toLowerCase();
                                        row.style.display = text.includes(course.course_code.toLowerCase()) ? '' : 'none';
                                    });
                                }
                            });
                            resultsBox.appendChild(item);
                        });
                    }

                    resultsBox.classList.add('show'); // Show the dropdown
                })
                .catch(function (err) {
                    console.error('Search error:', err);
                });

        }, 300); // 300ms debounce delay
    });

    // Hide search results dropdown when clicking outside
    document.addEventListener('click', function (e) {
        if (!searchInput.contains(e.target) && !resultsBox.contains(e.target)) {
            resultsBox.classList.remove('show');
        }
    });

});
