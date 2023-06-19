// Update the element with the given id
function update(id) {
    let element = document.getElementById(id);
    promise = fetchData();
    console.log(promise);

    // then() is executed if everything is fine
    promise.then(value => {
        let notification = value.notification;
        element.innerHTML = notification;
    }).catch(err => {
        console.log("Catched error: " + err);
    });
}        

// Call a PHP script that returns JSON data
async function fetchData() {
    let response = await fetch('fetch.php');

    console.log(response.status); // 200
    console.log(response.statusText); // OK

    if (response.status === 200) {        
        return await response.json();        
    } 
    else {
        throw 'Status error: ' + response.status;
    }
}

function deleteAnime(animeId, ownerId) {
    send("delete_anime", "?id=" + animeId + "&owner_id=" + ownerId);
}

function send(url, body) {

    let xhr = new XMLHttpRequest();

    xhr.open("POST", "/" + url, true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.send(body);

    xhr.onload = function () {
      if (xhr.status === 200) {
        // Redirect to the notification endpoint
        window.location.href = 'get_notification';
      } else {
        console.log('Delete request failed');
      }
    };
}

