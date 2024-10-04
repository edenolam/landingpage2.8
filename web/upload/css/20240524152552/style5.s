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
/******************nav************************/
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
    background-color:#f39c12;
    & h2 {
        margin: 0;
        font-size: 2em;
        color:#F9F4F4;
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

////////////////*****************************partie dynamique modifiable***********************/////////////////

.content-section{
    background-color: #FFFFFF;
    color:#7f8c8d;
    text-align:justify;
    line-height:30px;
    word-wrap: break-word; 
    display:flex;
    justify-content:center;
    align-items:stretch;
    flex-direction:row;
    flex-wrap:wrap;
    padding: 0;
}
.marge{
    flex:1 0 30%;
    display:flex !important;
    flex-direction:column;
}
.text_redac{
    padding: 20px;
    flex:1 1 auto;
}

.carte{
    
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


.carte-texte { 
    margin:0 25px;            
}

.lead {
    font-size: 18px;
    font-weight: 400;
}


/****************banner*********************/


.banner {
    padding: 60px 0;
    background-color:#f39c12;
    & h2 {
        margin: 0;
        font-size: 2em;
        color:#F9F4F4;
    }
    
    & ul {
        margin-bottom: 0;
    }
    
    & li{
         margin-bottom: 10px;
        }
}


.banner-social-buttons {
    margin-top: 0;
}



///**************footer*************///

footer {
    background-color:darken(@gris,30);
    padding:60px 0px;
    color:white;
    & .titre_ancre_footer > li > a{
        text-decoration: none;
        color: @gris;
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
        & i { position:relative; 
              top:-5px; 
          }
    }
}
p.copyright {
    margin: 15px 0 0;
}


//////////************************media queries**************************//////////////

@media(min-width:@w-md) {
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


//////////************************media queries 767px**************************//



@media (max-width:@w-lg) {
    .marge{
    flex:1 0 70%;
    display:flex !important;
    flex-direction:column;
    padding: 30px 0;
    }
}


@media(max-width:767px){
    .content-section{
    padding: 50px 0 20px;
    background-color: #f9f4f4;
    color:#7f8c8d;
    text-align:justify;
    line-height:30px;
    word-wrap: break-word; 
}


    .carte-texte > h2{
        font-size: 1.5em;
    }

    .text_redac{
        width:100%;
        padding: 10px;
    }

}
/*******partie couleurs*********/
@media(max-width:767px){
    .intro-header{
        text-align: center;
        padding: 80px 0;
            &  h2 {
            text-align: center;
            padding-bottom:20px;
            font-size: 2em;
            }     
}
    ul.social-buttons > li {
       display: inline-block;
        margin-bottom: 20px;
        padding: 0;
    }

    ul.social-buttons > li:last-child {
        margin-bottom: 0;
    }
}

@media(max-width:1199px) {
    .banner{
        text-align: center;
        padding: 50px 0;
            &  h2 {
            text-align: center;
            padding-bottom:20px;
            font-size: 2em;
            }
    }
}



/*******partie footer*********/
@media(max-width: 767px) {
 footer {
    padding:30px 0px;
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