<?php
require_once 'config/database.php';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section id="home" class="section-padding pt-0">
    <div class="row align-items-center" style="min-height: 80vh;">
        <div class="col-md-6">
            <h1 class="display-3 fw-bold mb-4">Experience the <span class="text-neon-blue">Future</span> of Driving</h1>
            <p class="lead mb-4">Rent premium electric vehicles with <span class="text-neon-green">zero emissions</span> and maximum flash. Join the green revolution today.</p>
            <div class="d-flex gap-3">
                <a href="auth/register.php" class="btn btn-primary btn-lg px-4">Get Started <i class="fas fa-arrow-right ms-2"></i></a>
                <a href="#vehicles" class="btn btn-outline-light btn-lg px-4">Browse Fleet</a>
            </div>
        </div>
        <div class="col-md-6 text-center">
            <div class="glass-card p-5 animate__animated animate__fadeInRight">
                <!-- Using a font awesome icon as placeholder or a real image if available -->
                 <i class="fas fa-bolt fa-10x text-neon-blue mb-0"></i>
                 <h2 class="mt-4 fst-italic">I AM FLASH</h2>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="section-padding">
    <div class="text-center mb-5">
        <h2 class="display-5 fw-bold"><span class="text-neon-blue">Why Choose</span> Electric?</h2>
        <p class="lead text-muted">The smart choice for you and the planet.</p>
    </div>
    <div class="row g-4">
        <!-- Feature 1 -->
        <div class="col-md-4 col-lg-2"> <!-- 5 cols requires custom or col-lg-2.4 (not standard) -> using 5 cols loop or just simple grid -->
             <!-- Let's use 3-2 split or just flow -->
        </div>
        <!-- Changing to 3 cols for better standard bootstrap or just listing 5 fluidly -->
        <!-- Let's do 5 key benefits as requested -->
        
        <div class="col-md-4">
            <div class="glass-card text-center h-100 p-4 vehicle-card">
                <div class="feature-icon">
                    <i class="fas fa-leaf fa-2x text-neon-green"></i>
                </div>
                <h5>Environment Friendly</h5>
                <p class="small text-muted">Reduce your carbon footprint with 100% emission-free driving.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card text-center h-100 p-4 vehicle-card">
                <div class="feature-icon">
                    <i class="fas fa-bolt fa-2x text-warning"></i>
                </div>
                <h5>Energy Efficient</h5>
                <p class="small text-muted">Superior energy conversion compared to combustion engines.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card text-center h-100 p-4 vehicle-card">
                <div class="feature-icon">
                    <i class="fas fa-microchip fa-2x text-info"></i>
                </div>
                <h5>Modern Technology</h5>
                <p class="small text-muted">Experience cutting-edge tech and autonomous features.</p>
            </div>
        </div>
        <div class="col-md-6 mt-4">
             <div class="glass-card text-center h-100 p-4 vehicle-card w-75 mx-auto">
                <div class="feature-icon">
                    <i class="fas fa-wind fa-2x text-white"></i>
                </div>
                <h5>Zero Emission</h5>
                <p class="small text-muted">Clean air for everyone. No tailpipe pollutants.</p>
            </div>
        </div>
        <div class="col-md-6 mt-4">
             <div class="glass-card text-center h-100 p-4 vehicle-card w-75 mx-auto">
                <div class="feature-icon">
                    <i class="fas fa-wallet fa-2x text-success"></i>
                </div>
                <h5>Low Cost</h5>
                <p class="small text-muted">Save on fuel and maintenance with lower operational costs.</p>
            </div>
        </div>
    </div>
</section>

<!-- Vehicles Section -->
<section id="vehicles" class="section-padding">
    <div class="text-center mb-5">
        <h2 class="display-5 fw-bold">Our <span class="text-neon-blue">Flash</span> Fleet</h2>
        <p class="lead text-muted">Check out our available top-tier electric vehicles.</p>
    </div>
    
    <div class="row g-4">
        <?php
        try {
            // Fetch available vehicles (limit 6)
            $stmt = $pdo->query("SELECT * FROM vehicles LIMIT 6");
            while ($row = $stmt->fetch()) {
                ?>
                <div class="col-md-4">
                    <div class="glass-card h-100 vehicle-card p-0">
                        <div class="vehicle-img-wrapper">
                            <!-- Placeholder image logic -->
                            <img src="assets/images/<?php echo htmlspecialchars($row['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($row['vehicle_name']); ?>"
                                 onerror="this.src='https://via.placeholder.com/400x250/1a1a2e/ffffff?text=<?php echo urlencode($row['vehicle_name']); ?>'">
                        </div>
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary rounded-pill"><?php echo strtoupper($row['vehicle_type']); ?></span>
                                <span class="badge <?php echo $row['status'] == 'available' ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </div>
                            <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($row['vehicle_name']); ?></h4>
                            <p class="text-muted small mb-3"><i class="fas fa-battery-full text-success"></i> <?php echo $row['total_kwh']; ?> kWh Capacity</p>
                            
                            <div class="d-flex justify-content-between align-items-end">
                                <div>
                                    <small class="text-muted">Daily Rate</small>
                                    <h5 class="mb-0 text-neon-blue">Rp <?php echo number_format($row['rental_price'], 0, ',', '.'); ?></h5>
                                </div>
                                <a href="auth/login.php" class="btn btn-sm btn-outline-light">Rent Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        } catch (PDOException $e) {
            echo '<div class="col-12 text-center text-danger">Error loading vehicles.</div>';
        }
        ?>
    </div>
    <div class="text-center mt-5">
        <a href="auth/register.php" class="btn btn-primary px-5">View All Vehicles</a>
    </div>
</section>

<!-- About Section -->
<section id="about" class="section-padding pb-5">
    <div class="glass-card p-5">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <i class="fas fa-building fa-5x text-white-50 mb-4"></i>
                <h2 class="display-5 fw-bold mb-3">About <span class="text-neon-blue">I AM FLASH</span></h2>
                <p class="lead">Accelerating Indonesia's transition to sustainable energy.</p>
                <p>Founded with a vision to revolutionize transportation, I AM FLASH provides an ecosystem for electric vehicle rentals that is accessible, affordable, and futuristic. We believe in a cleaner, greener Indonesia driven by advanced technology.</p>
            </div>
            <div class="col-md-6 border-start border-secondary ps-md-5">
                <h4 class="mb-3 text-neon-green"><i class="fas fa-eye me-2"></i> Our Vision</h4>
                <p class="mb-4">To be the leading electric vehicle rental ecosystem in Southeast Asia, making zero-emission mobility the new standard.</p>
                
                <h4 class="mb-3 text-neon-blue"><i class="fas fa-bullseye me-2"></i> Our Mission</h4>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Provide high-quality, maintained EVs.</li>
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Educate the public on EV benefits.</li>
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Create a seamless digital rental experience.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
