<input type="text" placeholder="search" id="search">
<button onclick="searchByKeyWord()">Search</button>

<table>

    <tr>
        <th>Sl.NO</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>City</th>
        <th>Country</th>
        <th>Mobile</th>
        <th>Date</th>
    </tr>

    <?php

    foreach ($customers as $customer) { ?>
        <tr id="customer-<?= $customer['id'] ?>">
            <td><?= $customer['id'] ?></td>
            <td><?= $customer['first_name'] ?></td>
            <td><?= $customer['last_name'] ?></td>
            <td><?= $customer['city'] ?></td>
            <td><?= $customer['country'] ?></td>
            <td><?= $customer['mobile_number'] ?></td>
            <td><?= $customer['date_n_time'] ?></td>
        </tr>

    <?php }   ?>


</table>

<button onclick="previousPage()">Previous</button>
<button>Next</button>


<script>
    function searchByKeyWord() {

        let search_URL = "http://localhost:8080/customers/search";
        let search = document.getElementById('search').value;

        fetch(search_URL + '?keyword=' + search)
            .then(response => response.json())
            .then(data => {
                // Clear existing table rows
                const table = document.querySelector('table');
                const rows = table.querySelectorAll('tr:not(:first-child)');
                rows.forEach(row => row.remove());

                // Populate table with search results
                data.forEach(customer => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${customer.id}</td>
                        <td>${customer.first_name}</td>
                        <td>${customer.last_name}</td>
                        <td>${customer.city}</td>
                        <td>${customer.country}</td>
                        <td>${customer.mobile_number}</td>
                        <td>${customer.date_n_time}</td>
                    `;
                    table.appendChild(row);
                });
            })
            .catch(error => {
                console.error('Error:', error);
            });

    }

    function previousPage() {



    }
</script>