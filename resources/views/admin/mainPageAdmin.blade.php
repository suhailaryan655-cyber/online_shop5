<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Electronic Trade</title>
    <link rel="stylesheet" href="{{ asset('css/Secondstyles.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="container">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <h1>ElectroTrade</h1>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="#" onclick="showSection('dashboard')">Dashboard</a></li>
                    <li><a href="#" onclick="showSection('products')">Products</a></li>
                    <li><a href="#" onclick="showSection('orders')">Orders</a></li>
                    <li><a href="#" onclick="showSection('users')">Users</a></li>
                    <li><a href="#" onclick="showSection('reports')">Reports</a></li>
                    <li><a href="#" onclick="showSection('settings')">Settings</a></li>
                </ul>
            </nav>
        </aside>
        <main class="main-content">
            <header class="header">
                <h2>Dashboard</h2>
            </header>

            <!-- Dashboard Section -->
            <section id="dashboard" class="content-section">
                <section class="cards">
                    <div class="card">
                        <h3>Total Sales</h3>
                        <p>$15,000</p>
                    </div>
                    <div class="card">
                        <h3>New Users</h3>
                        <p>150</p>
                    </div>
                    <div class="card">
                        <h3>Products Sold</h3>
                        <p>1,200</p>
                    </div>
                    <div class="card">
                        <h3>Pending Orders</h3>
                        <p>20</p>
                    </div>
                </section>
                <section class="charts">
                    <div class="chart">
                        <h3>Sales Overview</h3>
                        <canvas id="salesChart"></canvas>
                    </div>
                    <div class="chart">
                        <h3>User Growth</h3>
                        <canvas id="userChart"></canvas>
                    </div>
                </section><br>
                <section class="charts">
                    <div class="chart">
                        <h3>Vendor Growth</h3>
                        <canvas id="vendorChart"></canvas>
                    </div>
                </section>
            </section>

            <!-- Products Section -->
            <section id="products" class="content-section" style="display: none;">
                <h2>Products</h2>
                <p>Here you can manage your products.</p>

                <button type="button" name="btn_show_products" onclick="showProduction('products')">Show Products</button>


                <!-- Add more product management details here -->
            </section>

            <!-- Orders Section -->
            <section id="orders" class="content-section" style="display: none;">
                <h2>Orders</h2>
                <p>Here you can manage your orders.</p>
                <!-- Add more order management details here -->
            </section>

            <!-- Users Section -->
            <section id="users" class="content-section" style="display: none;">
                <h2>Users</h2>
                <p>Here you can manage your users.</p>
                <!-- Add more user management details here -->
            </section>

            <!-- Reports Section -->
            <section id="reports" class="content-section" style="display: none;">
                <h2>Reports</h2>
                <p>Here you can view reports.</p>
                <!-- Add report viewing details here -->
            </section>

            <!-- Settings Section -->
            <section id="settings" class="content-section" style="display: none;">
                <h2>Settings</h2>
                <p>Here you can manage your settings.</p>
                <!-- Add settings management details here -->
            </section>
        </main>
    </div>

    <script>
        // Function to show and hide sections
        function showSection(sectionId) {
            const sections = document.querySelectorAll('.content-section');
            sections.forEach(section => {
                if (section.id === sectionId) {
                    section.style.display = 'block';
                } else {
                    section.style.display = 'none';
                }
            });
        }

        // Function to fetch and display products
        function showProduction(sectionId) {
            fetch('/products') // Adjusted to use a web route
                .then(response => response.json())
                .then(data => {
                    let productsHtml = '<ul>';
                    data.forEach(product => {
                        productsHtml += `<li>${product.name} - $${product.price}</li>`;
                    });
                    productsHtml += '</ul>';
                    document.getElementById(sectionId).innerHTML = productsHtml;
                })
                .catch(error => console.error('Error fetching products:', error));
        }

        // Chart initialization
        const ctx1 = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx1, {
            type: 'line',
            data: {
                labels: ['January', 'February', 'March', 'April', 'May', 'June'],
                datasets: [{
                    label: 'Sales',
                    data: [1200, 1900, 3000, 5000, 4200, 5000],
                    borderColor: 'rgba(75, 132, 192, 1)',
                    backgroundColor: 'rgba(95, 192, 142, 0.1)',
                    fill: true,
                    tension: 0.3,
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Sales ($)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Months'
                        }
                    }
                }
            }
        });

        const ctx2 = document.getElementById('userChart').getContext('2d');
        const userChart = new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: ['January', 'February', 'March', 'April', 'May', 'June'],
                datasets: [{
                    label: 'New Users',
                    data: [30, 50, 70, 90, 110, 150],
                    backgroundColor: 'rgba(153, 102, 255, 0.2)',
                    borderColor: 'rgba(153, 102, 255, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Users'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Months'
                        }
                    }
                }
            }
        });

        const ctx3 = document.getElementById('vendorChart').getContext('2d');
        const vendorChart = new Chart(ctx3, {
            type: 'bar',
            data: {
                labels: ['January', 'February', 'March', 'April', 'May', 'June'],
                datasets: [{
                    label: 'New Vendors',
                    data: [30, 50, 70, 90, 110, 150],
                    backgroundColor: 'rgba(153, 102, 255, 0.2)',
                    borderColor: 'rgba(103, 102, 25, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Vendors'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Months'
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>
