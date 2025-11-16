function validateCategory() {
    var categorySelect = document.getElementById('categorySelect');
    var fileInput = document.getElementById('fileInput');
    var errorMessage = document.getElementById('errorMessage');

    if (categorySelect.value === "") {
        errorMessage.innerText = "Category is required.";
        return false;
    } else {
        errorMessage.innerText = "";
        fileInput.click(); 
    }
}

document.getElementById('fileInput').addEventListener('change', function (event) {
    const files = event.target.files;
    const picContainer = document.querySelector('.pic');


    picContainer.innerHTML = '';

    for (let i = 0; i < Math.min(files.length, 10); i++) {
        const file = files[i];
        const reader = new FileReader();

        reader.onload = function (e) {
            
            const img = document.createElement('img');
            img.src = e.target.result;
            img.alt = 'Image ' + (i + 1); 

           
            picContainer.appendChild(img);
        };

        reader.readAsDataURL(file);
    }
});

function redirect(page) {
    window.location.href = page;


}



window.addEventListener('DOMContentLoaded', (event) => {
    var currentDate = new Date();
    
 
    var year = currentDate.getFullYear();
    var month = ('0' + (currentDate.getMonth() + 1)).slice(-2);
    var day = ('0' + currentDate.getDate()).slice(-2);
    var hours = ('0' + currentDate.getHours()).slice(-2);
    var minutes = ('0' + currentDate.getMinutes()).slice(-2);
    
    var currentDateTime = year + '-' + month + '-' + day + 'T' + hours + ':' + minutes;
    
    
    document.getElementById('start_time').value = currentDateTime;
});


document.getElementById("start_time").addEventListener("change", function() {
    var startTimeValue = new Date(this.value);
    document.getElementById("end_time").min = this.value;
    
    var endTimeValue = new Date(document.getElementById("end_time").value);
    if (endTimeValue < startTimeValue) {
        document.getElementById("end_time").value = this.value;
    }
});


