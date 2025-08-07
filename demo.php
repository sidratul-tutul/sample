<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>RentX – Home</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Inter', sans-serif;
    }

    body {
      background: #f9f9f9;
      color: #333;
    }

    header {
      background: #fff;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid #eee;
      position: sticky;
      top: 0;
      z-index: 100;
    }

    header .logo {
      font-weight: 700;
      font-size: 1.5rem;
      color: #2c3e50;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 1.5rem;
    }

    nav a {
      text-decoration: none;
      color: #2c3e50;
      font-weight: 500;
    }

    .auth-buttons a {
      margin-left: 1rem;
      padding: 0.5rem 1rem;
      text-decoration: none;
      border-radius: 4px;
      font-weight: 500;
    }

    .btn {
      background: #2980b9;
      color: #fff;
    }

    .btn-outline {
      border: 1px solid #2980b9;
      color: #2980b9;
    }

    .hero-section {
      display: flex;
      justify-content: space-between;
      padding: 4rem 2rem;
      background: #ecf0f1;
      flex-wrap: wrap;
    }

    .tenant-section, .landlord-cta {
      flex: 1;
      min-width: 300px;
      margin: 1rem;
    }

    .tenant-section h1 {
      margin-bottom: 1rem;
    }

    .tenant-section input, .tenant-section select {
      padding: 0.6rem;
      margin-right: 1rem;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .listings {
      padding: 2rem;
      background: #fff;
    }

    .listing-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      margin-top: 1rem;
    }

    .card {
      background: #f7f7f7;
      border-radius: 6px;
      padding: 1rem;
      flex: 1 1 250px;
      border: 1px solid #ddd;
    }

    .card h3 {
      margin-bottom: 0.5rem;
    }

    .card span {
      font-weight: 600;
      color: #2c3e50;
    }

    .landlord-glimpse {
      padding: 2rem;
      background: #ecf0f1;
    }

    .stats-grid {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
      margin-top: 1rem;
    }

    .stat-box {
      background: #fff;
      border-radius: 6px;
      padding: 1rem;
      flex: 1 1 150px;
      text-align: center;
      border: 1px solid #ccc;
    }

    .stat-box h3 {
      font-size: 1.8rem;
      color: #2980b9;
    }

    footer {
      background: #2c3e50;
      color: #ecf0f1;
      padding: 2rem;
    }

    .footer-columns {
      display: flex;
      gap: 3rem;
      flex-wrap: wrap;
    }

    .footer-columns h4 {
      margin-bottom: 0.8rem;
    }

    .footer-columns ul {
      list-style: none;
    }

    .footer-columns a {
      text-decoration: none;
      color: #ecf0f1;
      display: block;
      margin-bottom: 0.5rem;
    }

    @media (max-width: 768px) {
      .hero-section {
        flex-direction: column;
        padding: 2rem 1rem;
      }

      .listing-grid, .stats-grid {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">RentX</div>
    <nav>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">Browse Units</a></li>
        <li><a href="#">For Landlords</a></li>
      </ul>
    </nav>
    <div class="auth-buttons">
      <a href="#" class="btn-outline">Login</a>
      <a href="#" class="btn">Register</a>
    </div>
  </header>

  <section class="hero-section">
    <div class="tenant-section">
      <h1>Find Your Next Home</h1>
      <input type="text" placeholder="Search by area or property name" />
      <br />
      <select>
        <option>All Areas</option>
        <option>Banani</option>
        <option>Gulshan</option>
      </select>
      <select>
        <option>Property Type</option>
        <option>Residential</option>
        <option>Furnished</option>
      </select>
      <br />
      <button class="btn">Search Properties</button>
    </div>
    <div class="landlord-cta">
      <h2>Are You a Landlord?</h2>
      <p>Manage your properties, track rent, and fill vacancies fast.</p>
      <a href="#" class="btn-outline">Go to Dashboard</a>
    </div>
  </section>

  <section class="listings">
    <h2>Featured Listings</h2>
    <div class="listing-grid">
      <div class="card">
        <h3>Luxury Apartment in Banani</h3>
        <p>3 Beds, 3 Baths, 2300 sq ft</p>
        <span>BDT 90,000/month</span>
        <br><br>
        <button class="btn-outline">View Details</button>
      </div>
      <div class="card">
        <h3>Furnished Flat in Gulshan</h3>
        <p>2 Beds, 2 Baths, 1600 sq ft</p>
        <span>BDT 75,000/month</span>
        <br><br>
        <button class="btn-outline">View Details</button>
      </div>
      <!-- Add more listing cards -->
    </div>
  </section>

  <section class="landlord-glimpse">
    <h2>Your Property Overview</h2>
    <div class="stats-grid">
      <div class="stat-box">
        <h3>5</h3>
        <p>Total Properties</p>
      </div>
      <div class="stat-box">
        <h3>12</h3>
        <p>Current Tenants</p>
      </div>
      <div class="stat-box">
        <h3>2</h3>
        <p>Vacant Units</p>
      </div>
      <div class="stat-box">
        <h3>৳120K</h3>
        <p>This Month’s Rent</p>
      </div>
    </div>
    <br>
    <a href="#" class="btn">Manage Properties</a>
  </section>

  <footer>
    <div class="footer-columns">
      <div>
        <h4>For Tenants</h4>
        <ul>
          <li><a href="#">Browse Units</a></li>
          <li><a href="#">Tenant Help</a></li>
        </ul>
      </div>
      <div>
        <h4>For Landlords</h4>
        <ul>
          <li><a href="#">Dashboard</a></li>
          <li><a href="#">Add Property</a></li>
        </ul>
      </div>
      <div>
        <h4>Company</h4>
        <ul>
          <li><a href="#">About</a></li>
          <li><a href="#">Contact</a></li>
        </ul>
      </div>
    </div>
  </footer>

</body>
</html>
