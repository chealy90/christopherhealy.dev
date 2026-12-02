<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/header.css" />
    <link rel="stylesheet" href="styles/common-style.css" />
    <title>Too Much Data? | Home</title>
    <script src="https://kit.fontawesome.com/20841764b8.js" crossorigin="anonymous"></script>
</head>
<body>
    <?php
        include_once('header.php')
    ?>
    <main>
        
        <section id="splash-section">
            <div id="splash-mask">
                <h1>Too Much Data?</h1>
                <h2>The Growing Questions Around Data Centres</h2>
            </div>
        </section>
        <section>
        <div class="horizontal-fig">
            <div>
                <h2>What Makes This Report Necessary?</h2>
                <p class="blue-border">Data centres have been around for three quarters of a century, but not always as we know them today.
                    Pioneered in the early days of computing by leaders like IBM, data centers have moved from basic storage rooms, to massive enterprises, requiring intensive maintenance and resouces.
                </p>
                <p class="blue-border">
                    The world's data consumption is growing exponentially, 221 zettabytes are forecast to be consumed in 2026 
                    alone. This follows a trend of ever-increasing usage (Demandsage 2026). 
                    With these growth rates, the need for data centres to expand presents a striking infrastructure challenge.
                </p>
            </div>
            <figure>
                <img src="img/data_consumption.png" />
                <figcaption>Global Data Consumption Between 2015 and 2026</figcaption>
            </figure>
        </div>
        </section>
        <section>
        <p class="blue-border">
            This growth is not without controversy. The construction and expansion of data centres has in many cases provoked backlash from the communities impacted by them.
            The goal of this site is to examine how data centres have come to the forefront of discussion around the future of computing. I hope to provide a balanced view into the consequences of new and existing sites, and examine their consequences from a legal and ethical standpoint. 
        </p>

        <h4 class="cta">Follow the links to learn more!</h4>
        </section>
    </main>
    
    <?php include_once('footer.php') ?>
    
</body>
</html>



