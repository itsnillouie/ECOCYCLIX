<!-- Navigation bar container -->
<nav class="navbar navbar-expand-lg bg-secondary text-uppercase fixed-top" id="mainNav">
    
    <!-- Bootstrap container for layout alignment -->
    <div class="container">
        
        <!-- Brand/logo link that scrolls to the top of the page -->
        <a class="navbar-brand" href="#page-top">Ecocyclix</a>
        
        <!-- Toggle button for collapsing navbar on smaller screens -->
        <button class="navbar-toggler text-uppercase font-weight-bold bg-primary text-white rounded" 
                type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" 
                aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            Menu
            <!-- Font Awesome icon for hamburger menu -->
            <i class="fas fa-bars"></i>
        </button>
        
        <!-- Collapsible navbar content -->
        <div class="collapse navbar-collapse" id="navbarResponsive">
            
            <!-- Right-aligned navigation items -->
            <ul class="navbar-nav ms-auto">
                
                <!-- Navigation link to the "Loads" section -->
                <li class="nav-item mx-0 mx-lg-1">
                    <a class="nav-link py-3 px-0 px-lg-3 rounded" href="#portfolio">Loads</a>
                </li>
                
                <!-- Navigation link to the "Location" section -->
                <li class="nav-item mx-0 mx-lg-1">
                    <a class="nav-link py-3 px-0 px-lg-3 rounded" href="#map">Location</a>
                </li>

                <!-- Navigation link to logout -->
                <li class="nav-item mx-0 mx-lg-1">
                    <a class="nav-link py-3 px-0 px-lg-3 rounded" href="logout.php">Logout</a> 
                </li>
                
                <!-- Display user's balance dynamically using PHP -->
                <li class="nav-item mx-0 mx-lg-1">
                    <span class="nav-link py-3 px-0 px-lg-3 rounded text-warning">
                        Balance: <?php echo isset($wallet['balance']) ? '₱' . number_format($wallet['balance'], 2) : '₱0.00'; ?>
                    </span>
                </li>
            </ul>
        </div>
    </div>
</nav>