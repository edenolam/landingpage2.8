/********** VARIABLES ***********/
@w-xs:576px;
@w-sm:768px;
@w-md:992px;
@w-lg:1200px;

@gris:#666666;
@orange:#D44204;
@bleu:#078FD9;
@rouge:#D92121;

body,
html {
    width: 100%;
    height: 100%;
    background-color: #A59696;
}

.fa{
     color:#7f8c8d;
}

a{
    text-decoration: none;
}

body{
    font-family: "Raleway","Helvetica Neue",Helvetica,Arial,sans-serif;
    }
h1,
h2,
h3,
h4,
h5,
h6 {
    font-family: "Raleway","Helvetica Neue",Helvetica,Arial,sans-serif;
    font-weight: 600;
}

.topnav {
    font-size: 14px; 

    & nav {

            & li {
                padding-top:10px;
            }
            & a {
                color:@gris;
                &:hover {
                    color:black;
                }
                &.active {
                    color:@orange;
                }
            }
        }
}

.lead {
    font-size: 18px;
    font-weight: 400;
}

/**************************liens*****************************/
.network-name {
    font-size: 14px;
    font-weight: 400;
    letter-spacing: 1px;
    color:#595151;
}

/******************header*******************************/

.intro-header{
    padding: 100px 0 60px;
    background-color:#474141;
    & h2 {
        margin: 0;
        font-size: 2em;
        color:#A59696;
    }
    & ul {
        margin-bottom: 0;
    }
    
    & li{
         margin-bottom: 10px;
        }
}
.intro-social-buttons{
  margin-top: 10px;
}
////*****************************partie dynamique modifiable***********************////

.content-section:nth-child(2n+1){
    background-color: #998282;
    color:#7f8c8d;
    text-align:justify;
    line-height:30px;
    word-wrap: break-word; 
}

.content-section:nth-child(2n+0){
    text-align:justify;
    color:#7f8c8d;
    line-height:30px;
    word-wrap: break-word;
    margin-left: 50%;
    background-color: #a59696;
}



.text_redac{
    width: 50%;
    padding: 35px;
}

.section-heading {
    margin-bottom: 30px;
    font-size: 1.5em;     
    
}

.section-heading-spacer {
    float: left;
    width: 200px;
    border-top: 3px solid #e7e7e7;   
}

.carte{}

.carte-texte { 
    margin:0 25px;            
}

.marge{
    padding: 20px;
}

/****************banner*********************/


.banner {
    padding: 80px 0;
    color: #A59696;
    background-color:#474141;
    & h2 {
        margin: 0;
        font-size: 2em;
    }
    
    & ul {
        margin-bottom: 0;
    }
    
    & li{
         margin-bottom: 10px;
        }
}
.social-buttons {
    margin-top: 0;
}



///**************footer*************///

footer {
    background-color:darken(@gris,30);
    padding:80px 0px;
    color:#fff;
    & .titre_ancre_footer > li > a{
        text-decoration: none;
        color: @gris;
    }
    & #link-bottom {
        display:block;
        border:2px solid #fff; 
        border-radius:50%; 
        max-width:35px; 
        max-height:35px; 
        line-height:35px; 
        margin:0px auto;
        & i { position:relative; 
              top:-5px; 
          }
    }
}
p.copyright {
    margin: 15px 0 0;
}


//////////************************media queries**************************//////////////

@media(min-width:1000px) {
.text_redac{
    background-color: #fff;
      transition:  1s;
      box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
         // transform: rotateZ(360deg); /* Standard syntax */
    }

.text_redac:hover{
      box-shadow: 0 0px 0px 0 rgba(0, 0, 0, 0), 0 0px 0px 0 rgba(0, 0, 0, 0.19);
         // transform: rotateZ(360deg); /* Standard syntax */
    }
}


/************************media queries 767 px**************************/

/****************header************************/
@media(max-width:@w-sm) {
    .intro-header {
        padding-top: 30px;
     
    }
    .intro-message {
        padding-bottom: 10%;
    }

    .intro-message > h2 {
        font-size: 2em;
        padding: 10%;
    }

    ul.social-buttons > li {
        display: inline-block;
        margin-bottom: 20px;
        padding: 0;
    }

      ul.social-buttons > li:last-child {
        margin-bottom: 10%;
    }

    .intro-divider {
       display: none;
    }
}
/****************content************************/
@media(max-width:767px){

    .content-section:nth-child(2n+1){
    padding: 50px 0 20px;
    background-color: #f9f4f4;
    text-align:justify;
    line-height:30px;
    word-wrap: break-word; 

    }

    .content-section:nth-child(2n+0){
        padding: 50px 0 20px;
        text-align:justify;
        line-height:30px;
        word-wrap: break-word;
        margin-left: 0;
        color: #fff;

    }

     .carte-texte > h2{
        font-size: 1.5em;
    }

    .text_redac{
        width:100%;
        padding: 10px;
    }

    .section-heading-spacer{
        display: none;
    }

}
/********************banner************************/
@media(max-width:767px) {
        .banner {
            text-align: center;
            padding: 50px 0;
                &  h2 {
                text-align: center;
                padding-bottom:20px;
                font-size: 2em;
            }
    }
}

/********************footer************************/
@media(max-width: 767px) {
 footer {
    background-color:darken(@gris,30);
    padding:30px 0px;
    color:white;
    & .titre_ancre_footer{
        text-align: center;
    }
    & .footer-menu-divider{
        display: none;
    }
    & #link-bottom {
        display:block;
        border:2px solid white; 
        border-radius:50%; 
        max-width:35px; 
        max-height:35px; 
        line-height:35px; 
        margin:0px auto;
        color:white; 
        margin-top: 10px;
        & i { position:relative; 
              top:-5px; 
          }
    }
}   
p.copyright {
    margin: 15px 0 0;
    text-align: center;
}
}