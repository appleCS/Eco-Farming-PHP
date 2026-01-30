<?php
session_start();
?>

<html>

    <head>
        <title>About Us</title> 
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
        <link type="text/css" href="css3.css" rel="stylesheet"/>

    </head>

    <body>

        <section>
            <div class="section-header">
                <div class="container">
                    <h2>Contact Us</h2>
                    <p>The Department of Agriculture (DOA) functions under the Ministry of Agriculture and is one of the 
                        largest government departments with a high profile community of agricultural scientists and a 
                        network of institutions covering different agro ecological regions island wide.</p>
                </div>
            </div>

            <div class="container">
                <div class="row">
                    <div class="contact-info">
                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>

                            <div class="contact-info-content">
                                <h4>Address</h4>
                                <p>Department of Agriculture,<br>P.O.Box. 01,<br>Peradeniya </p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="fas fa-phone"></i>
                            </div>

                            <div class="contact-info-content">
                                <h4>Phone</h4>
                                <p>+94 812 388331 / 32/ 34</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>

                            <div class="contact-info-content">
                                <h4>Email</h4>
                                <p>info@doa.gov.lk</p>
                            </div>
                        </div>
                        <div class="contact-form">
                            <form id="contact-form">
                                <h2>Send Message</h2>
                                <div class="input-box">
                                    <input type="text" required="true">
                                    <span>Full Name</span>
                                </div>
                                <div class="input-box">
                                    <input type="email" required="true"> 
                                    <span>Email</span>
                                </div>
                                <div class="input-box">
                                    <textarea required="true"></textarea>
                                    <span>Message</span>
                                </div>

                                <div class="input-box">
                                    <input type="submit" value="Send">
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </body>
</html>
