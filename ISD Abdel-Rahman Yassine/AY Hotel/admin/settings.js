
//Update shutdown
document.addEventListener('DOMContentLoaded', function() {
    var shutdownToggle = document.getElementById('shutdown-toggle');
  

    var shutdownSetting = localStorage.getItem('shutdownSetting');
    if (shutdownSetting === 'enabled') {
      shutdownToggle.checked = true;
    }
  
    shutdownToggle.addEventListener('change', function() {
      if (shutdownToggle.checked) {
        localStorage.setItem('shutdownSetting', 'enabled');
        alert('Website Shutdown Successful');
      } else {
        localStorage.setItem('shutdownSetting', 'disabled');
      }
    });
  });
function add_feature()
{
  let data = new FormData();
  data.append('name',feature_s_form.value);
  data.append('add_feature');

}

document.addEventListener('DOMContentLoaded', function() {
    
  var form = document.getElementById('management_s_form');

  form.addEventListener('submit', function(e) {
    e.preventDefault(); 

    var ceoName = document.getElementById('ceo-name-input').value;

    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'update_management_team.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    
    var data = 'ceo-name-input=' + encodeURIComponent(ceoName);

    xhr.onreadystatechange = function() {
      if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
        
        var response = xhr.responseText;
        
        if (response === 'Success') {
          
          alert('Settings updated successfully.');

          
          location.reload();
        } else {
         
          alert('Error updating settings. Please try again.');
        }
      }
    };

    xhr.send(data);
  });
});

  //Update Site title and about
document.addEventListener('DOMContentLoaded', function() {
    
    var form = document.getElementById('general_s_form');
  
    form.addEventListener('submit', function(e) {
      e.preventDefault(); 
  
      var siteTitle = document.getElementById('site-title').value;
      var siteAbout = document.getElementById('site-about').value;
  
      var xhr = new XMLHttpRequest();
      xhr.open('POST', 'update_general_settings.php', true);
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
  
      
      var data = 'site-title=' + encodeURIComponent(siteTitle) + '&site-about=' + encodeURIComponent(siteAbout);
  
      xhr.onreadystatechange = function() {
        if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
          
          var response = xhr.responseText;
          
          if (response === 'Success') {
            
            alert('Settings updated successfully.');
  
            
            location.reload();
          } else {
           
            alert('Error updating settings. Please try again.');
          }
        }
      };
  
      xhr.send(data);
    });
  });




  //add room
// Function to handle form submission via AJAX
const addRoomForm = document.getElementById('add_room_form');
const roomTableBody = document.getElementById('room-data');

// Add an event listener to the form submission
addRoomForm.addEventListener('submit', function (event) {
  event.preventDefault(); // Prevent the form from submitting

  // Get the form data
  const formData = new FormData(addRoomForm);
  const row = document.createElement('tr');

  // Create table cells and populate them with form data
  formData.forEach(function (value, key) {
    const cell = document.createElement('td');
    cell.textContent = value;
    row.appendChild(cell);
  });

  // Create the action cell with a delete button
  const actionCell = document.createElement('td');
  const deleteButton = document.createElement('button');
  deleteButton.textContent = 'Delete';
  deleteButton.classList.add('btn', 'btn-danger', 'btn-sm');
  deleteButton.addEventListener('click', function () {
    row.remove();
  });
  actionCell.appendChild(deleteButton);
  row.appendChild(actionCell);

  // Append the row to the table body
  roomTableBody.appendChild(row);

  // Reset the form
  addRoomForm.reset();
});

// Function to retrieve room data from the database via AJAX
function retrieveRoomData() {
  // Send a GET request to the PHP file
  var xhr = new XMLHttpRequest();
  xhr.open("GET", "retrieve_room_data.php", true);
  xhr.onreadystatechange = function () {
      if (xhr.readyState === 4 && xhr.status === 200) {
          // Handle the response
          var response = xhr.responseText;
          // Update the table with the retrieved data
          document.getElementById("room-data").innerHTML = response;
      }
  };
  xhr.send();
}

retrieveRoomData();


  

  