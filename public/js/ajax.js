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

function deleteAnime(animeId) {
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'delete_anime', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === XMLHttpRequest.DONE) {
            if (xhr.status === 200) {
                // Redirect to the notification endpoint
                window.location.href = 'get_notification';
            } else {
                console.log('Delete request failed');
            }
        }
    };
    var data = JSON.stringify({ anime_id: animeId, owner_id: <?php echo $user_id; ?> });
    xhr.send(data);
}

