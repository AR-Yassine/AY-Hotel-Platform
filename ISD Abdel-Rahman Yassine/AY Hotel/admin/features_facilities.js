
//Facilities 
document.addEventListener('DOMContentLoaded', function() {
    // Function to fetch and display facilities
    function fetchAndDisplayFacilities() {
        fetch('fetch_facilities.php')
            .then(response => response.json())
            .then(data => {
                const tbody = document.getElementById('facilites-data');
                tbody.innerHTML = ''; // Clear existing content
                data.forEach((facility, index) => {
                    const row = `<tr>
                        <th scope="row">${index + 1}</th>
                        <td>${facility.facility_name}</td>
                        <td>
                            <button class="btn btn-danger btn-sm delete-btn" data-id="${facility.id}">Delete</button>
                        </td>
                    </tr>`;
                    tbody.innerHTML += row;
                });
                // Reattach event listeners after updating the table
                attachEventListeners();
            })
            .catch(error => console.error('Error fetching facilities:', error));
    }

    // Function to attach event listeners to edit and delete buttons
    function attachEventListeners() {
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', handleEdit);
        });

        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', handleDelete);
        });
    }

    // Function to handle editing a facility
    function handleEdit(event) {
        const id = event.target.dataset.id;
        fetch(`fetch_facility.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('facility_name_inp').value = data.facility_name;
                document.getElementById('facilities_s_form').dataset.id = id;
                new bootstrap.Modal(document.getElementById('facilities-s')).show();
            })
            .catch(error => console.error('Error fetching facility:', error));
    }

    // Function to handle deleting a facility
    function handleDelete(event) {
        const id = event.target.dataset.id;
        fetch(`delete_facility.php?id=${id}`)
            .then(response => response.text())
            .then(result => {
                if (result === 'Success') {
                    // Refresh the facilities table after successful deletion
                    fetchAndDisplayFacilities();
                } else {
                    console.error('Error deleting facility:', result);
                }
            })
            .catch(error => console.error('Error deleting facility:', error));
    }

    // Initial fetch and display of facilities
    fetchAndDisplayFacilities();

    // Attach event listeners to edit and delete buttons
    attachEventListeners();

    // Handle form submission for adding a new facility
    document.getElementById('facilities_s_form').addEventListener('submit', function(event) {
        event.preventDefault();
        const name = document.getElementById('facility_name_inp').value;
        const formData = new FormData();
        formData.append('facility_name', name);

        fetch('add_facility.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(result => {
            if (result === 'Success') {
                // Refresh the facilities table after successful addition
                fetchAndDisplayFacilities();
                // Close the modal
                const modal = new bootstrap.Modal(document.getElementById('facilities-s'));
                modal.hide();
            } else {
                console.error('Error adding facility:', result);
            }
        })
        .catch(error => console.error('Error adding facility:', error));
    });
});

//Features

document.addEventListener('DOMContentLoaded', function() {
    // Function to fetch and display features
    function fetchAndDisplayFeatures() {
        fetch('fetch_features.php')
            .then(response => response.json())
            .then(data => {
                const tbody = document.getElementById('features-data');
                tbody.innerHTML = ''; // Clear existing content
                data.forEach((feature, index) => {
                    const row = `<tr>
                        <th scope="row">${index + 1}</th>
                        <td>${feature.feature_name}</td> 
                        <td>
                            <button class="btn btn-danger btn-sm delete-btn" data-id="${feature.id}">Delete</button>
                        </td>
                    </tr>`;
                    tbody.innerHTML += row;
                });
                // Reattach event listeners after updating the table
                attachEventListeners();
            })
            .catch(error => console.error('Error fetching features:', error));
    }

    // Function to attach event listeners to edit and delete buttons
    function attachEventListeners() {
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', handleEdit);
        });

        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', handleDelete);
        });
    }

    // Function to handle editing a feature
    function handleEdit(event) {
        const id = event.target.dataset.id;
        fetch(`fetch_feature.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('feature_name_inp').value = data.feature_name;
                document.getElementById('feature_s_form').dataset.id = id;
                new bootstrap.Modal(document.getElementById('feature-s')).show();
            })
            .catch(error => console.error('Error fetching feature:', error));
    }

    // Function to handle deleting a feature
    function handleDelete(event) {
        const id = event.target.dataset.id;
        fetch(`delete_feature.php?id=${id}`)
            .then(response => response.text())
            .then(result => {
                if (result === 'Success') {
                    // Refresh the features table after successful deletion
                    fetchAndDisplayFeatures();
                } else {
                    console.error('Error deleting feature:', result);
                }
            })
            .catch(error => console.error('Error deleting feature:', error));
    }

    // Initial fetch and display of features
    fetchAndDisplayFeatures();

    // Attach event listener to form submission for adding a new feature
    document.getElementById('feature_s_form').addEventListener('submit', function(event) {
        event.preventDefault();
        const name = document.getElementById('feature_name_inp').value;
        const formData = new FormData();
        formData.append('feature_name', name);

        fetch('add_feature.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(result => {
            if (result === 'Success') {
                // Clear the input field
                document.getElementById('feature_name_inp').value = '';
                // Refresh the features table after successful addition
                fetchAndDisplayFeatures();
                // Close the modal
                const modal = new bootstrap.Modal(document.getElementById('feature-s'));
                modal.hide();
            } else {
                console.error('Error adding feature:', result);
            }
        })
        .catch(error => console.error('Error adding feature:', error));
    });
});
