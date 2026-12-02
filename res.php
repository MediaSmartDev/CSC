<!doctype html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
   <link rel="icon" href="<?php require_once __DIR__ . '/Data/logos.php'; echo csc_logo_attr('favicon'); ?>" type="image/png">
   <!-- Bootstrap CSS -->
   <link rel="stylesheet" href="css/custom.css">
   <link rel="stylesheet" href="css/responsive.css">
   <link rel="stylesheet" href="css/color.css">
   <link rel="stylesheet" href="css/bootstrap.min.css">
   <link rel="stylesheet" href="css/fontawesome.css">
   <link rel="stylesheet" href="css/owl.carousel.min.css">
   <link rel="stylesheet" href="css/prettyPhoto.css">
   <link rel="stylesheet" href="css/audioplayer.css">
   <title>Résultats - Site officiel du CSConstantine</title>
   <style type="text/css">
       .fixture-date{
            font-weight: 600;
            text-transform: uppercase !important;
            font-size: 16px !important;
            color: #222 !important;
            min-width: 5rem;
       }
       .fixture-competition{
            ext-align: center;
            white-space: nowrap;
            min-width: 5rem;
       }
       .fixture-info{
           flex-grow: 1;
           justify-content: center;
        }
       
       #fixture {
           
       }
       
       .fixture-stage {
            font-weight: 600;
            font-size: 16px;
            line-height: 1.3rem;
            color: #222;
        }
        .fixture-stage-location {
            font-weight: 400;
            color: #222;
            font-size: 10px;
            line-height: 1rem;
        }
        
        .fixture-stage-container {
            display: flex;
            flex-direction: column;
            text-align: left;
            width: 10rem;
            padding: 0 0.8rem;
        }
        
        .fixture-info{
            flex-grow: 1;
            justify-content: center;
        }
        .fixture-info-container{
            display: flex;
            align-items: center;
        }
        .fixture-info-name{
            font-weight: 800;
            color: #222;
            font-size: 18px;
            //width: 21rem;
        }
        .fixture-info-name-home {
            text-align: right;
            margin-left: 1.2rem;
        }
        .fixture-info-badge{
            padding: 0 0.8rem;
            height: 4rem;
        }
        .fixture-info-match{
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }
        .fixture-info-score{
            height: 4rem;
            text-align: center;
        }
        
        .fixture-info-container-away {
            flex-direction: row-reverse;
        }
        
        .fixture-info-score>span {
            font-weight: 800;
            display: inline-block;
            height: 3.9rem;
            font-size: 24px;
            line-height: 3.6rem;
            text-align: center;
            color: #fff;
            background: linear-gradient(180deg,#2c4481 0,#181733);
            width: auto;
            min-width: 5rem;
            margin: 0 0.1rem;
            padding: 0 1rem;
    }
   </style>
</head>
<body>
    <!--Wrapper Start-->
    <div class="wrapper">
       <header id="main-header" class="main-header"> 
        <div class="topbar">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-sm-6">
                        <ul class="topsocial">
                          <li><a href="#" class="fb"><i class="fab fa-facebook-f"></i></a></li>
                          <li><a href="#" class="tw"><i class="fab fa-twitter"></i></a></li>
                          <li><a href="#" class="insta"><i class="fab fa-instagram"></i></a></li>
                          <li><a href="#" class="in"><i class="fab fa-linkedin-in"></i></a></li>
                          <li><a href="#" class="yt"><i class="fab fa-youtube"></i></a></li>
                        </ul>
                    </div>
                    <div class="col-md-6 col-sm-6">
                        <ul class="toplinks">
                            <li class="lang-btn">
                                <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> FR </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton"> 
                                        <a class="dropdown-item" href="#">FR</a> 
                                        <a class="dropdown-item" href="#">AR</a> 
                                    </div>
                                </div>
                            </li>
                            
                            <!--<li class="acctount-btn"> <a href="#">Compte</a> </li>-->
                            
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="logo-navbar">
            <div class="container">
                <div class="row">
                    <div class="col-md-2 col-sm-5">
                        <div class="logo"><a href="index-2.html"><img src="images/logo-dark.png" alt=""></a></div>
                    </div>
                    <div class="col-md-10 col-sm-7">
                        <nav class="main-nav">
                            <ul>
                                <li class="nav-item drop-down"> <a href="#">Club</a>
                                    <ul>
                                        <li><a href="identite.html">Identité</a></li>
                                        <li><a href="histoire.html">Histoire</a></li>
                                        <li><a href="">Palmarès</a></li>
                                        <li><a href="partenaire.html">Partenaire</a></li>
                                        <li><a href="">Presse</a></li>
                                        <li><a href="">SSPA CSConstantine</a></li>
                                        <li><a href="">Sponsors</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item drop-down"><a href="#">Equipe première</a>
                                    <ul>
                                        <li><a href="index.html">Actualité</a></li>
                                        <li><a href="calendrier.html">Calendrier des matchs</a></li>
                                        <li><a href="resultats.html">Résultat</a></li>
                                        <li><a href="classement.html">Classement</a></li>
                                        <li><a href="joueurs.html">Joueurs</a></li>
                                        <li><a href="gallerie.html">Photos</a></li>
                                    </ul>
                                </li>

                                <li class="nav-item drop-down"> <a href="#">Visite Virtuelle</a></li>
                                <li class="nav-item drop-down"> <a href="#">Equipe réserve</a></li>
                                <li class="nav-item"> <a href="">CSC TV</a></li>

                                <li class="nav-item drop-down"> <a href="#">Contact</a></li>
                                <!--<li class="nav-item buy-ticket"> <a href="#">Buy Tickets</a> </li>-->
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>                        
    </header>

        <div class="match-header wf100">
           <div class="container">
               <div class="row">
                   <div class="col-md-12">
                       <h5>CHAMPIONNAT D'ALGÉRIE DE FOOTBALL</h5>
                       <p>LIGUE 1</p>
                       <ul class="teamz">
                           <li class="mt-left"><img src="images/logocsc.png" alt=""> <strong>CS Constantine</strong> </li>
                           <li class="mt-center-score">
                               <div class="score-left"> <span>3</span></div>
                               <div class="score-right"> <span>1</span></div>
                           </li>
                           <li class="mt-right"><img src="images/logomco.png" alt=""> <strong>MC Oran</strong> </li>
                       </ul>
                       <ul class="match-score">
                           <li class="text-right">
                               <p>Derradji <span>(14')</span> <i class="fas fa-futbol"></i></p>
                               <p>Yaiche<span>(25')</span> <i class="fas fa-futbol"></i></p>
                               <p>Mebaraco<span>(65')</span> <i class="fas fa-futbol"></i></p>
                           </li>
                           <li class="text-left">
                               <p><i class="fas fa-futbol"></i> Jon Taylor <span>(1 goal)</span></p>
                           </li>
                       </ul>
                   </div>
               </div>
           </div>
           <ul class="m-date-loc">
              <li><i class="fas fa-calendar-alt"></i> 22 Octobre 2021</li>
              <li class="pipeline"> | </li>
              <li><i class="fas fa-map-marker-alt"></i> Stade Ben Abdelmalek Ramdane, CNE</li>
           </ul>
        </div>

         <!--Main Content Start-->
        <div class="main-content innerpagebg wf100 p80">
            <!--News Large Page Start--> 
            <!--Start-->
            <div class="news-large">
               <div class="container">
                  <div class="row">
                     <!--News Start-->
                     <div class="col-lg-12">
                        <div class="row">
                           <div class="col-md-12">
                              <div class="match-results-table">
                                <h4>Résultats des matches</h4>
                                <table id="fixture">
                                    <thead>
                                       <tr>
                                          <td></td>
                                          <td>1</td>
                                          <td>2</td>
                                          <td></td>
                                          <td></td>
                                       </tr>
                                    </thead>
                                    <tr>
                                        <td><div class="fixture-date">VEN 22 Oct</div></td>
                                        <td><div class="fixture-competition">LIGUE 1</div></td>
                                        <td>
                                            <div class="fixture-stage-container">
                                                <div class="fixture-stage">Journée 1</div>
                                                <div class="fixture-stage-location">Stade Ben Abdelmalek Ramdane </div>      
                                            </div>
                                        </td>
                                        <td>
                                            <!--#1-->
                                            <div class="fixture-info">
                                                <!--#2-->
                                                <div class="fixture-info-container">
                                                    <div class="fixture-info-name fixture-info-name-home">CS Constantine</div>
                                                    <div class="fixture-info-badge">logo</div>
                                                </div>
                                                <!--#3-->
                                                <div class="fixture-info-badge">
                                                    <div class="fixture-info-score">
                                                        <span>3 - 1</span>
                                                    </div>
                                                </div>
                                                <!--#4-->
                                                <div class="fixture-info-container">
                                                    <div class="fixture-info-badge">logo</div>
                                                    <div class="fixture-info-name">USM Alger</div>
                                                </div>  
                                            </div>
                                        </td>
                                        <td><div class="">action</td>
                                    </tr>
                                    <tr>
                                       <td>Indy Eleven</td>
                                       <td>25</td>
                                       <td>28</td>
                                       <td>04</td>
                                       <td>10</td>
                                    </tr>
                                 </table>
                              </div>
                              <img src="images/advertisehere.jpg" alt="" class="img-responsive"> 
                           </div>
                           <!--Match Results End--> 
                        </div>
                        <!--Team Prograss Start-->
                        <div class="team-one-scrore">
                           <h4>Indy Eleven <span>(W)</span></h4>
                           <ul>
                              <!--Box Start-->
                              <li>
                                 <div class="progress-circle over50 p58">
                                    <span>58.7%</span>
                                    <div class="left-half-clipper">
                                       <div class="first50-bar"></div>
                                       <div class="value-bar"></div>
                                    </div>
                                 </div>
                                 <strong>Shot Accuracy</strong> 
                              </li>
                              <!--Box End--> 
                              <!--Box Start-->
                              <li>
                                 <div class="progress-circle over50 p68">
                                    <span>68.0%</span>
                                    <div class="left-half-clipper">
                                       <div class="first50-bar"></div>
                                       <div class="value-bar"></div>
                                    </div>
                                 </div>
                                 <strong>Possesion</strong> 
                              </li>
                              <!--Box End--> 
                              <!--Box Start-->
                              <li>
                                 <div class="progress-circle over50 p78">
                                    <span>78.0%</span>
                                    <div class="left-half-clipper">
                                       <div class="first50-bar"></div>
                                       <div class="value-bar"></div>
                                    </div>
                                 </div>
                                 <strong>Passes Accuracy</strong> 
                              </li>
                              <!--Box End--> 
                              <!--Box Start-->
                              <li>
                                 <div class="progress-circle over50 p88">
                                    <span>88.2%</span>
                                    <div class="left-half-clipper">
                                       <div class="first50-bar"></div>
                                       <div class="value-bar"></div>
                                    </div>
                                 </div>
                                 <strong>Total Accuracy</strong> 
                              </li>
                              <!--Box End-->
                           </ul>
                        </div>
                        <!--Team Prograss End--> 
                        <!--Team Prograss Start-->
                        <div class="team-one-scrore team-two">
                           <h4>North Carolina <span>(L)</span></h4>
                           <ul>
                              <!--Box Start-->
                              <li>
                                 <div class="progress-circle over50 p58">
                                    <span>58.7%</span>
                                    <div class="left-half-clipper">
                                       <div class="first50-bar"></div>
                                       <div class="value-bar"></div>
                                    </div>
                                 </div>
                                 <strong>Shot Accuracy</strong> 
                              </li>
                              <!--Box End--> 
                              <!--Box Start-->
                              <li>
                                 <div class="progress-circle over50 p68">
                                    <span>68.0%</span>
                                    <div class="left-half-clipper">
                                       <div class="first50-bar"></div>
                                       <div class="value-bar"></div>
                                    </div>
                                 </div>
                                 <strong>Possesion</strong> 
                              </li>
                              <!--Box End--> 
                              <!--Box Start-->
                              <li>
                                 <div class="progress-circle over50 p78">
                                    <span>78.0%</span>
                                    <div class="left-half-clipper">
                                       <div class="first50-bar"></div>
                                       <div class="value-bar"></div>
                                    </div>
                                 </div>
                                 <strong>Passes Accuracy</strong> 
                              </li>
                              <!--Box End--> 
                              <!--Box Start-->
                              <li>
                                 <div class="progress-circle over50 p88">
                                    <span>88.2%</span>
                                    <div class="left-half-clipper">
                                       <div class="first50-bar"></div>
                                       <div class="value-bar"></div>
                                    </div>
                                 </div>
                                 <strong>Total Accuracy</strong> 
                              </li>
                              <!--Box End-->
                           </ul>
                        </div>
                        <!--Team Prograss End--> 
                        <!--Video Start-->
                        <div class="watchvideohighlights">
                           <h4>Watch Video Highlights</h4>
                           <div class="video-img"> <a href="#"><i class="far fa-play-circle"></i></a> <img src="images/videoimg.jpg" alt=""> </div>
                        </div>
                        <!--Video End-->
                        <div class="match-players">
                           <div class="row">
                              <div class="col-md-6">
                                 <div class="team-palyers">
                                    <h4>North Carolina</h4>
                                    <table>
                                       <tr>
                                          <td>2</td>
                                          <td><strong>Williams Lee</strong> <span>(Defender)</span></td>
                                          <td><i class="fas fa-square"></i> <i class="fas fa-futbol"></i></td>
                                       </tr>
                                       <tr>
                                          <td>5</td>
                                          <td><strong>Philips Hunt</strong> <span>(GoalKeeper)</span></td>
                                          <td><i class="fas fa-square"></i> <i class="fas fa-futbol"></i></td>
                                       </tr>
                                       <tr>
                                          <td>7</td>
                                          <td><strong>Harry Simmon</strong> <span> (Defender)</span></td>
                                          <td><i class="fas fa-square"></i> <i class="fas fa-square"></i> <i class="fas fa-futbol"></i></td>
                                       </tr>
                                       <tr>
                                          <td>19</td>
                                          <td><strong>Callum Mark</strong> <span>(MidFielder)</span></td>
                                          <td><i class="fas fa-square"></i> <i class="fas fa-futbol"></i></td>
                                       </tr>
                                       <tr>
                                          <td>22</td>
                                          <td><strong>Dan Cameron</strong> <span>(Forwarder)</span></td>
                                          <td><i class="fas fa-square"></i> <i class="fas fa-futbol"></i></td>
                                       </tr>
                                    </table>
                                 </div>
                              </div>
                              <div class="col-md-6">
                                 <div class="team-palyers c2">
                                    <h4>Indy Eleven</h4>
                                    <table>
                                       <tr>
                                          <td>25</td>
                                          <td><strong>Williams Lee</strong> <span>(Defender)</span></td>
                                          <td><i class="fas fa-square"></i> <i class="fas fa-futbol"></i></td>
                                       </tr>
                                       <tr>
                                          <td>18</td>
                                          <td><strong>Philips Hunt</strong> <span>(GoalKeeper)</span></td>
                                          <td><i class="fas fa-square"></i> <i class="fas fa-futbol"></i></td>
                                       </tr>
                                       <tr>
                                          <td>3</td>
                                          <td><strong>Harry Simmon</strong> <span> (Defender)</span></td>
                                          <td><i class="fas fa-square"></i> <i class="fas fa-square"></i> <i class="fas fa-futbol"></i></td>
                                       </tr>
                                       <tr>
                                          <td>99</td>
                                          <td><strong>Callum Mark</strong> <span>(MidFielder)</span></td>
                                          <td><i class="fas fa-square"></i> <i class="fas fa-futbol"></i></td>
                                       </tr>
                                       <tr>
                                          <td>8</td>
                                          <td><strong>Dan Cameron</strong> <span>(Forwarder)</span></td>
                                          <td><i class="fas fa-square"></i> <i class="fas fa-futbol"></i></td>
                                       </tr>
                                    </table>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="player-bio">
                           <h4>Match Report</h4>
                           <div class="txt">
                              <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus, omnis voluptas assumenda est, omnis dolor repellendus. Temporibus autem quibusdam et aut officiis debitis aut rerum necessitatibus.</p>
                              <blockquote> Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt labore at magnam </blockquote>
                              <p>Consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident.</p>
                           </div>
                        </div>
                        <div class="match-image-collection">
                           <h4>Match Image Collection</h4>
                           <img src="images/nlarge5.jpg" alt=""> 
                        </div>
                     </div>
                     <!--News End--> 
                     
                  </div>
               </div>
            </div>
            <!--End--> 
         </div>
         <!--Main Content End--> 
         <!--Main Footer Start-->
         <footer class="wf100 main-footer">
            <div class="container">
               <div class="row">
                  <!--Footer Widget Start-->
                  <div class="col-lg-3 col-md-6">
                     <div class="footer-widget about-widget">
                        <img src="images/logo.png" alt="">
                        <p> Fusce ac pharetra urna. Duis non lacus sit amet lacus interdum facilisis sed non est ut mi metus semper. </p>
                        <address>
                           <ul>
                              <li><i class="fas fa-map-marker-alt"></i> 4700 Millenia Blvd # 175, Orlando, FL 32839, USA</li>
                              <li><i class="fas fa-phone"></i> +1 321 2345 678-7</li>
                              <li><i class="fas fa-envelope"></i> info@soccer.com
                                 contact@soccer.com 
                              </li>
                           </ul>
                        </address>
                     </div>
                  </div>
                  <!--Footer Widget End--> 
                  <!--Footer Widget Start-->
                  <div class="col-lg-3 col-md-6">
                     <div class="footer-widget">
                        <h4>About Soccer</h4>
                        <ul class="footer-links">
                           <li><a href="#"><i class="fas fa-angle-double-right"></i> About Club</a></li>
                           <li><a href="#"><i class="fas fa-angle-double-right"></i> Matche Schedules</a></li>
                           <li><a href="#"><i class="fas fa-angle-double-right"></i> Groups Table</a></li>
                           <li><a href="#"><i class="fas fa-angle-double-right"></i> Teams</a></li>
                           <li><a href="#"><i class="fas fa-angle-double-right"></i> Statistics</a></li>
                           <li><a href="#"><i class="fas fa-angle-double-right"></i> Qualifiers</a></li>
                           <li><a href="#"><i class="fas fa-angle-double-right"></i> Ticket Bookings</a></li>
                           <li><a href="#"><i class="fas fa-angle-double-right"></i> Shoes</a></li>
                           <li><a href="#"><i class="fas fa-angle-double-right"></i> T-Shirts</a></li>
                           <li><a href="#"><i class="fas fa-angle-double-right"></i> Sports Wear</a></li>
                           <li><a href="#"><i class="fas fa-angle-double-right"></i> Accessories</a></li>
                           <li><a href="#"><i class="fas fa-angle-double-right"></i> Shop</a></li>
                           <li><a href="#"><i class="fas fa-angle-double-right"></i> Contact us</a></li>
                           <li><a href="#"><i class="fas fa-angle-double-right"></i> Media Room</a></li>
                        </ul>
                     </div>
                  </div>
                  <!--Footer Widget End--> 
                  <!--Footer Widget Start-->
                  <div class="col-lg-3 col-md-6">
                     <div class="footer-widget">
                        <h4>Recent Instagram</h4>
                        <ul class="instagram">
                           <li><img src="images/insta1.jpg" alt=""></li>
                           <li><img src="images/insta2.jpg" alt=""></li>
                           <li><img src="images/insta3.jpg" alt=""></li>
                           <li><img src="images/insta4.jpg" alt=""></li>
                           <li><img src="images/insta5.jpg" alt=""></li>
                           <li><img src="images/insta6.jpg" alt=""></li>
                        </ul>
                     </div>
                  </div>
                  <!--Footer Widget End--> 
                  <!--Footer Widget Start-->
                  <div class="col-lg-3 col-md-6">
                     <div class="footer-widget">
                        <h4>Get Updated</h4>
                        <p> Sign up to Get Updated & latest offers with our Newsletter. </p>
                        <ul class="newsletter">
                           <li>
                              <input type="text" class="form-control" placeholder="Your Name">
                           </li>
                           <li>
                              <input type="text" class="form-control" placeholder="Your Emaill Address">
                           </li>
                           <li> <strong>We respect your privacy</strong>
                              <button><span>Subscribe</span></button>
                           </li>
                        </ul>
                     </div>
                  </div>
                  <!--Footer Widget End--> 
               </div>
            </div>
            <div class="container brtop">
               <div class="row">
                  <div class="col-lg-6 col-md-6">
                     <p class="copyr"> All Rights Reserved of Sports © 2020, Design & Developed By: <a href="#">GramoTech</a> </p>
                  </div>
                  <div class="col-lg-6 col-md-6">
                     <ul class="quick-links">
                        <li><a href="#">Home</a></li>
                        <li><a href="#">Players</a></li>
                        <li><a href="#">Fixtures</a></li>
                        <li><a href="#">Point Table</a></li>
                        <li><a href="#">Tickets</a></li>
                        <li><a href="#">Contact</a></li>
                     </ul>
                  </div>
               </div>
            </div>
         </footer>
         <!--Main Footer End--> 
         
         
      </div>
      <!--Wrapper End--> 
      <!-- Optional JavaScript --> 
      <script src="js/jquery-3.3.1.min.js"></script> 
      <script src="js/jquery-migrate-3.0.1.js"></script> 
      <script src="js/popper.min.js"></script> 
      <script src="js/bootstrap.min.js"></script> 
<script src="js/mobile-nav.js"></script>  
      <script src="js/owl.carousel.min.js"></script> 
      <script src="js/jquery.prettyPhoto.js"></script> 
      <script src="js/jquery.countdown.js"></script> 
      <script src="js/audioplayer.min.js"></script> 
      <script src="js/custom.js"></script>
   </body>
</html>