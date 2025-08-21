<?php
include "connection.php";
session_start();
if (isset($_SESSION['SESS_NAME'])!="") {
    header("Location: voter.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Voting System</title>
    <style>
        :root {
            --primary-blue: #1a73e8;
            --dark-blue: #0d47a1;
            --accent-red: #d32f2f;
            --light-red: #ffebee;
            --pure-white: #ffffff;
            --light-purple: #e8eaf6;
            --dark-purple: #5c6bc0;
            --text-dark: #202124;
            --text-light: #5f6368;
        }
        
        body {
            font-family: 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--light-purple);
            color: var(--text-dark);
            line-height: 1.6;
        }
        
        .header {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-purple));
            color: var(--pure-white);
            padding: 1.5rem 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .header h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 500;
        }
        
        .nav {
            background-color: var(--pure-white);
            padding: 1rem 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .nav-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .nav-links a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 500;
            font-size: 1.1rem;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        
        .nav-links a:hover {
            background-color: var(--light-purple);
            color: var(--dark-purple);
        }
        
        .main-content {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0 2rem;
        }
        
        .hero {
            background-color: var(--pure-white);
            border-radius: 8px;
            padding: 3rem;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
            border-top: 4px solid var(--accent-red);
        }
        
        .hero h2 {
            color: var(--dark-blue);
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        .hero p {
            color: var(--text-light);
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto 2rem;
        }
        
        .btn {
            display: inline-block;
            background-color: var(--primary-blue);
            color: var(--pure-white);
            padding: 0.8rem 2rem;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 500;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .btn:hover {
            background-color: var(--dark-blue);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .btn-red {
            background-color: var(--accent-red);
        }
        
        .btn-red:hover {
            background-color: #b71c1c;
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .feature-card {
            background-color: var(--pure-white);
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            border-top: 3px solid var(--dark-purple);
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }
        
        .feature-card h3 {
            color: var(--dark-purple);
            margin-top: 0;
        }
        
        .footer {
            background-color: var(--text-dark);
            color: var(--pure-white);
            text-align: center;
            padding: 2rem 0;
            margin-top: 3rem;
        }
        
        @media (max-width: 768px) {
            .nav-links {
                flex-direction: column;
                align-items: center;
                gap: 0.5rem;
            }
            
            .hero {
                padding: 2rem 1rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <h1>University Voting System</h1>
    </header>
    
    <nav class="nav">
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="register.php">Register</a></li>
            <li><a href="login.php">Login</a></li>
        </ul>
    </nav>
    
    <div class="main-content">
        <section class="hero">
            <h2>Cast Your Vote for Student Leaders</h2>
            <p>This system allows all registered students to vote for their favorite candidates for President and Vice President positions.</p>
            <a href="register.php" class="btn btn-red">Register Now</a>
            <a href="login.php" class="btn">Login to Vote</a>
        </section>
        
        <div class="features">
            <div class="feature-card">
                <h3>President Candidates</h3>
                <p>Vote for your preferred presidential candidate from the list of qualified students.</p>
            </div>
            
            <div class="feature-card">
                <h3>Vice President Candidates</h3>
                <p>Select your choice for vice president after completing your presidential vote.</p>
            </div>
            
            <div class="feature-card">
                <h3>Real-time Results</h3>
                <p>View live voting results once you've completed your voting process.</p>
            </div>
        </div>
    </div>
    
    <footer class="footer">
        <p>University Election System &copy; <?php echo date('Y'); ?></p>
    </footer>
</body>
</html>
<?php include "footer.php"; ?>