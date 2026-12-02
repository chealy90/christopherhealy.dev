<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/header.css" />
    <link rel="stylesheet" href="styles/common-style.css" />
    <title>Too Much Data | Background</title>
    <script src="https://kit.fontawesome.com/20841764b8.js" crossorigin="anonymous"></script>

</head>
<body>
    <?php
        include_once('header.php')
    ?>
    <main>
        <section>
            <h2>History and Background</h2>    
            <div class="horizontal-fig">
                <div>
                    <h3>1950s - Simple Origins</h3>
                    <p class="blue-border">
                        The first rudimentary data centres were created in the 1950s and '60s to house computing systems like the IBM 704. Given the enormous expense of computing during this time period, the ability to maintain such technology was limited to governments, universities, and large corporations (TRG Datacenters n.d.).
                        These massive machines occupied entire rooms and required their own operational systems, featuring cooling systems, raised floors, and heavy-duty power supplies. 
                    </p>
                </div>
                <figure>
                    <img src="img/1950s_data_centre.jpg" />
                    <figcaption>1950s Style Data Centre (TRG Datacentres, n.d.)</figcaption>
                </figure>
            </div>
        </section>
                <hr style="margin:auto;height:2px;width:60%;color:gray;background-color:gray">


        <section>
            <h3>The '90s and '00s: Expansion</h3>
            <div>
                <p class="blue-border">By the 1990s the need for data infrastructure had expanded to businesses of all sizes. While initially effective, on premises data storage made scaling difficult, as organisations required large capital investments to expand their data infrastructure. This along with a surge in demand due to the ".com" (Silicon Angle, 2014) boom paved the way for the next evolution: purpose built data centres.</p>
                <p class="blue-border">The 2000s saw the construction of purpose built data centres, these facilities were created to provide reliable and easily accessible storage of massive amounts of data, featuring extensive redundancy systems for power, cooling, and fire supression (TRG Datacenters, n.d.). These centres made it possible for cloud computing giants like Amazon Web Services and Microsoft Azure to emerge, providing computing solutions to companies that would otherwise require their own infrastructure
            </div>
        </section>

                <hr style="margin:auto;height:2px;width:60%;color:gray;background-color:gray">


        <section>
            <h3>The Future and Demands of AI</h3>
            <div class="horizontal-fig">
                <div>
                    <p class="blue-border">Developments in artificial intelligence have added extra demand for data processing. As of October 2026 there were 13,030 data centres recorded cross 181 countries, however the demand is expected to triple by 2030 (Programs.com, 2026).</p>
                    <p class="blue-border">With construction numbers increasing consistently year-on-year (Sherwood, 2024), I think it is important to consider how the nature of the data centres themselves are changing, and why this is leading to pushback.</p>
                </div>
                <div>
                    <figure>
                        <img src="img/construction_growth.avif"/>
                        <figcaption>Data Centre Construction (Sherwood, 2024)</figcaption>
                    </figure>
                </div>
            </div>
            

            <h3 style="margin: auto; text-align: center; margin-top: 160px; font-size: 2rem;">Modern Data Centres Are:</h3>
            <div class="three-panel">
                <div>
                    <h4>Larger</h4>
                    <i class="fa-solid fa-expand fa-2xl m50"></i>
                    <p>SpaceXAI are constructing a new site which will occupy 70,000 sq m, twice the area of the British Houses of Parliment. Meta's planned complex, Hyperion in Louisiana would take up roughly the same area as Heathrow Airport (BBC News, 2026)</p>
                </div>
                
                <div>
                    <h4>Consuming More Energy</h4>
                    <i class="fa-solid fa-bolt fa-2xl m50"></i>
                    <p>Data centre energy capacity grew by 400% between 2005 and 2025, now consuming 485 terawatt-hours (Visual Capitalist, 2025). A total estimate of 219 GW is predicted by 2030, with 50% - 70% of usage could be driven by AI (Bain and Company, 2026).</p>
                </div>

                <div>
                    <h4>Consuming More Water</h4>
                    <i class="fa-solid fa-droplet fa-2xl m50"></i>
                    <p>Data centres require millions of gallons of water to cool servers, with large sites requiring up to 5 million gallons per day. (Programs.com, 2026). In Batam Indonesia, 300 residents stormed a data centre to protest Nongsa Digital Park consuming their water during a drought (BBC News, 2026).
                </div>
            </div>

        </section>
        <section>
            <h2>Is It Worth It?</h2>
            <p class="blue-border">With the size and impact of these data centres changing at such a rapid pace, I believe we need to reexamine just how beneficial these sites really are. While there is undoubtedly a need to expand our capacity, the fact that residents, often from poorer communities, have to compete with companies for basic necessities makes me question the moral and ethical legitimacy of their expansion.</p>

        </section>

        </main>
            <?php include_once('footer.php') ?>


</body>
</html>