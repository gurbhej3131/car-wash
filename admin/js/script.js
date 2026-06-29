new DataTable('#emp', {
    info: false,
    ordering: false,
    paging: true,
    searching: true,
});

    



const search = document.querySelector('input[type="search"]');
search.className = "form-control rounded-pill";
search.placeholder = "Search";
const dtform = document.getElementsByClassName("dt-search");
dtform[0].firstChild.className = "d-none";


const lable = document.querySelector('lable[for"dt-lenght"]');
const dtlenght = document.getElementsByClassName("dt-length");
dtlenght[0].firstChild.className = "d-none";        

