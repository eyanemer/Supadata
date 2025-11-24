<!DOCTYPE html>

<html><head>
	<title>Supadata | Card</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
	<link rel="shortcut icon" href="assets/images/supadata_logo.png" >





	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" integrity="sha512-5A8nwdMOWrSz20fDsjczgUidUBR8liPYU+WymTZP1lmY9G6Oc7HlZv156XqnsgNUzTyMefFTcsFH/tnJE/+xBg==" crossorigin="anonymous" referrerpolicy="no-referrer">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">


	<style type="text/css">

		:root{
			--body-color:rgb(92, 92, 92);

			--card-color:rgb(70, 70, 70);
			--card-text-color:#fff;
		
			--link-color:#fff;
			--link-hover: rgb(169, 47, 47);

			--icon-color:#000;
			--icon-background:red;
			--hover-icon:rgb(255, 255, 255);

			--save-btn:rgb(124, 0, 0);
			--save-btn-hover:red;
		}
			

		

		@font-face {
		    font-family: 'RomanFont7';
		    src: url('/font/roman_font_7.ttf') format('truetype');
		    /* Vous pouvez également spécifier d'autres formats de police ici pour une compatibilité cross-browser, tels que woff et woff2 */
		}

		@font-face {
		    font-family: 'LouisGeorgeCafe';
		    src: url('/font/Louis George Cafe.ttf') format('truetype');
		    /* Vous pouvez également spécifier d'autres formats de police ici pour une compatibilité cross-browser, tels que woff et woff2 */
		}
        body{
        
                            background: var(--body-color);
                    }

        .sous_title_rbk{
            font-family: 'LouisGeorgeCafe', sans-serif;
            color: #9b9b9b;
            margin-top: 25px;
            margin-bottom: 10px;
        }

		.rbk_icons i{
			    margin-right: 10px;
		}

		.card_title_rbk {
		    
                       
                    font-family: 'RomanFont7', sans-serif;
                		    font-weight: bold;
		    text-transform: uppercase;
		}

		.card_post_rbk{
			font-family: 'LouisGeorgeCafe', sans-serif;
			text-transform: uppercase;
		}

		.experience_rbk{
			margin-top: 10px;
			margin-bottom: 10px;
		}

		.experience_rbk a{
			padding-left: 20px;
		    padding-right: 20px;
		    padding-top: 2px;
		    padding-bottom: 2px;
		    font-weight: 700;
		    background: #2ba9e1;
		    color: #fff !important;
		    border-radius: 5px;
		    box-shadow: 5px 5px 8px -5px #000;
		    display: table;
		    margin-bottom: 8px;
		}




		.rbk_face_img{
			position: absolute;
		    width: 130px;
		    top: 90px;
		    border-radius: 50%;
		    height: 130px;
		    left: 10px;
		    border: 5px solid #fff;
            background:#fff;
            transition: all 0.5s ease;
            overflow: hidden;
		}
		.rbk_face_img img{
			width: 100%;
		}
        .rbk_face_img:hover{
            width: 132px;
            height: 132px;
            box-shadow: 9px 8px 10px -9px
        }
		.rbk_campany_img{
			    position: absolute;
			    top: 115px;
			    width: 126px;
			    height: 110px;
			    right: 10px;
			    border: 4px solid #fff;
			    border-radius: 15px;
			    background:#fff;
			    transition: all 0.5s ease;   
			    overflow: hidden;
			}
		.rbk_campany_img img{
			width: 100%
		}
            .rbk_campany_img:hover{
                width: 128px;
                height: 112px;
                box-shadow: 9px 8px 10px -9px
            }
			.space_rbk{
				height: 60px;
			}
			.rbk_card{
				width: 40%;
			    box-shadow: 2px 6px 8px 2px  #00000063;
			    margin-top: 20px;
			    margin-bottom: 20px;
				background-color: var(--card-color);
				color: var(--card-text-color);
			}

			.cover_rbk{
				height: 180px;
				box-shadow: 0px 5px 9px -7px;
				border-radius: 5px 5px 0px 0px;
			}

			.rs_rbk{
				margin-top: 30px;
				margin-bottom: 30px;
			}
			.rs_rbk a{
				color: var(--link-color);
			    font-family: 'LouisGeorgeCafe', sans-serif;
			    font-weight: bold;
			    text-decoration: none;
			    font-size: 18px;
			}
			.rs_rbk a i{
				   
				    				        background: var(--icon-background);
                    				    color: var(--icon-color);
				    width: 40px;
				    height: 40px;
				    display: inline-flex;
				    justify-content: center;
				    align-items: center;
				    margin-right: 10px;
				    border-radius: 50%;
				    font-weight: bold;
				    font-size: 18px;
				}

				.rs_rbk a i:hover{
					
					                        background: #ffffff;
                    					
				}

			.rs_rbk li{
				list-style-type:none;
			}

			.rs_rbk li{
				padding-top: 5px;
			    padding-bottom: 5px;
			}

			.rs_rbk li:hover{

			                            background: var(--link-hover);
                    			}
			.title_dash_rbk{
				background: #fff;
			    box-shadow: 10px 8px 7px -10px;
			    padding-left: 33px;
			    padding-top: 25px;
			    padding-bottom: 15px;
			    font-size: 22px;
			    font-weight: bold;
			    font-family: 'LouisGeorgeCafe', sans-serif;
			}
			.scanCssTitle{
            font-size: 18px;
            font-weight: bold;
            line-height: 0px;
            margin-top: 65px;
            margin-left: 35px;
        }
        .scanCssSousTitle{
            margin-left: 35px;

        }
        .spaceQrCode{
            margin-bottom: 25px;
            margin-top: 25px;
            background: #dcdcdc30;
            padding: 15px;
            border-radius: 25px;
        }

		@media (max-width: 768px) {
            .rbk_alert_css {
                position: initial;
                right: 7px;
                top: 10px;
                padding-top: 30px;
                padding-bottom: 30px;
            }
			.scanCssTitle {

                margin-left: auto;
                text-align: center;
            }
            .scanCssSousTitle {
                margin-left: auto;
                text-align: center;
            }
            .qrCodeCss{
                margin-left: auto;
                margin-right: auto;
                display: block;
                text-align: center;
            }
		  .rbk_card{
				width: 100%;
                box-shadow: none;
                border: none;
                margin-top: 0px;
                margin-bottom: 0px;
			}

            .container{
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
            .rbk_face_img {
            position: absolute;
            width: 130px;
            top: 130px;
            border-radius: 50%;
            height: 80px;
            left: 10px;
            border: 4px solid #fff;
            height: 130px;
            background: #fff;
        }
			.rbk_campany_img{
			    width: 115px;
			    height: 100px;
			    top: 135px;
				}

			.space_rbk{
				height: 95px;
			}
		}

		

@media (min-width: 991.98px) {
main {
padding-left: 240px;
}
}

/* Sidebar */
.sidebar {
position: fixed;
top: 0;
bottom: 0;
left: 0;
padding: 58px 0 0; /* Height of navbar */
box-shadow: 0 2px 5px 0 rgb(0 0 0 / 5%), 0 2px 10px 0 rgb(0 0 0 / 5%);
width: 240px;
z-index: 600;
}

@media (max-width: 991.98px) {
.sidebar {
width: 100%;
}
}
.sidebar .active {
border-radius: 5px;
box-shadow: 0 2px 5px 0 rgb(0 0 0 / 16%), 0 2px 10px 0 rgb(0 0 0 / 12%);
}

.sidebar-sticky {
position: relative;
top: 0;
height: calc(100vh - 48px);
padding-top: 0.5rem;
overflow-x: hidden;
overflow-y: auto; /* Scrollable contents if viewport is shorter than content. */
}

.bg-white{
	padding-bottom: 0px;
    border-bottom: 1px solid gainsboro;
}


.rbk_modal{
    margin-top: 1.25rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 1rem;
    position: sticky;
    bottom: 0;
    background: linear-gradient(to bottom, rgba(0, 0, 0, 0), rgba(56, 56, 56, 0.9) 40%);
    padding: 1.5rem 2rem calc(1.75rem + var(--bottom-safety-height, 0rem));
    z-index: 1;
    border-bottom-right-radius: 12px;
    border-bottom-left-radius: 12px;
}
.rbk_btn_save{
    width: 70%;
    padding-top: 15px;
    padding-bottom: 15px;
    
    		background: var(--save-btn);
        border: none;
    border-radius: 50px;
    color: #fff;
    font-size: 18px;
    font-weight: bold;
    font-family: 'LouisGeorgeCafe', sans-serif;
	transition: 0.5s;
}
.rbk_btn_save:hover{
    
            background: var(--save-btn-hover);
    }
.modal-footer, .modal-header{
	border: none;
}
.rbk_control_modal{
	width: 100%;
    border-top: none;
    border-left: none;
    border-right: none;
    border-bottom: 1px solid gainsboro;
}


.rbk_control_modal {
  border: none;
  border-bottom: 2px solid gray;
  padding: 20px 0;
}

.rbk_control_modal::placeholder {
  font-size: 16px;
  position: relative;
  top: 10px;
  transition: top 0.3s;
  font-family: 'LouisGeorgeCafe', sans-serif;
}
.rbk_control_modal:focus {
	outline: none;
  	border-bottom: 2px solid #ffffff;
  	padding-bottom: 20px;
}
.rbk_control_modal:focus::placeholder {
	font-size: 13px;
  	top: 0;
}
.modal-footer{
	font-family: 'LouisGeorgeCafe', sans-serif;
}
.modal-title {
	font-family: 'LouisGeorgeCafe', sans-serif;
	font-weight: bold;
}
.modal-footer .btn{
    padding-left: 25px;
    padding-right: 25px;
    border-radius: 50px;
}
.modal-footer .btn-primary{
	background: #ffffff;
    border-color: #ffffff;

}
.modal-footer .btn-primary:hover{
    background: #ffffffb0;
	border-color: #ffffffb0;
}
.rbk_alert_css{
    position: fixed;
    right: 7px;
    top: 10px;
    padding-top: 30px;
    padding-bottom: 30px;
}
	</style>

</head>
<body>




  <div class="container">
    
  <div class="d-flex justify-content-center align-items-center">
	  <div class="card mx-auto rbk_card">

		  <img src="/uploads/{{$data->CoverPhoto}}" width="100%" height="180" class="cover_rbk">
		  <div class="row">
		  	<div class="col-md-6">
                                <div class="rbk_face_img">
								<img src="/uploads/{{$data->ProfilePicture }}" alt="Profile Picture">
		  		</div>
                		  	</div>
		  	<div class="col-md-6">
		  		<div class="rbk_campany_img">
				  <img src="/uploads/{{$data->CompanyLogo}}" alt="Company Logo">
		  		</div>
		  	</div>
		  </div>
		  <div class="space_rbk"></div>

		  <div class="card-body">
		    <h2 class="card_title_rbk">{{$data->name}} </h2>
		    <h4 class="card_post_rbk">{{$data->CompanyName}} </h4>
            
		    <!--<div class="experience_rbk">
		    	<a>AWS Certified Developer </a>
		    	<a>Certified Ethical Hacker (CEH)</a>
		    	<a>Google Partner</a>

		    </div>-->

		    <div class="rs_rbk">
                <!--<div class="sous_title_rbk">Personal info</div>-->

		    		<li>
		    			<a href="mailto:contact@designet-tn.com">
				    		<i class="fa fa-envelope" aria-hidden="true"></i> 
							{{$data->email}}
				    	</a>
		    		</li>

		    		<li>
		    			<a href="">
				    		<i class="fa fa-phone" aria-hidden="true"></i> {{$data->Phone}}
				    	</a>
		    		</li>


		    		<li>
		    			<a href="" target="_blank">
				    		<i class="fa fa-globe" aria-hidden="true"></i>
							{{$data->URLCompany}}
				    	</a>
		    		</li>

                                        <li>
		    			<a href="">
				    		<i class="fa fa-map-marker" aria-hidden="true"></i>
				    		{{$data->Address}}
				    	</a>
		    		</li>
                    
					<!--                    <div class="sous_title_rbk">Social</div>
					-->




					                    <li>
		    			<a href="/{{$data->FacebookLink}}" target="_blank">
				    		<i class="fa-brands fa-facebook-f"></i> 
				    	</a>
		    		</li>
					


					

		    		<li>
		    			<a href="" target="_blank">
				    		<i class="fa-brands fa-twitter"></i> X Twitter
				    	</a>
		    		</li>
					
					                    <li>
		    			<a href="" target="_blank">
				    		<i class="fa-brands fa-instagram"></i> Instagram
				    	</a>
		    		</li>
										

					                    <li>
		    			<a href="" target="_blank">
				    		<i class="fa-brands fa-whatsapp"></i> Whatsapp
				    	</a>
		    		</li>
					

					

					
                                        <li>
		    			<a href="" target="_blank">
				    		<i class="fa-brands fa-skype"></i> Skype
				    	</a>
		    		</li>
                    
                                        <li>
		    			<a href="" target="_blank">
				    		<i class="fa-brands fa-telegram"></i> Telegram
				    	</a>
		    		</li>
                    

                                        <li>
		    			<a href="" target="_blank">
				    		<i class="fa-brands fa-github"></i> GitHub
				    	</a>
		    		</li>
                    
                    









                    <div class="rbk_modal">
                        <button type="button" class="rbk_btn_save" data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@mdo">Save Contact</button>
                    </div>
                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" style="z-index: 99999">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Email Ala Ben Daoud's details to yourself</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
							<form action="" method="POST">
                                <input type="hidden" name="_token" value="Ahf5XTD97ST5Olz1N80mLRhBqiV4cXzsUi27NXrb">								<div class="modal-body">

									<div class="mb-3">

										<input type="text" class="rbk_control_modal" id="recipient-name" name="email" placeholder="Your Email address:">

                                        <input type="hidden" name="url" value="https://scardlink.com/card/s30m93rbk11">
                                        <input type="hidden" name="name" value="Raed Ben khelifa">
                                        <input type="hidden" name="id" value="11">
                                        <input type="hidden" name="email2" value="contact@designet-tn.com">
                                        
									</div>


								</div>
								<div class="modal-footer">
									<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Close</button>
									<button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Send</button>
								</div>
							</form>
							<div class="container">
                                <div class="spaceQrCode">
                                    <div class="row">

                                        <div class="col-md-6">
                                            <p class="scanCssTitle">Scan business card</p>
                                            <p class="scanCssSousTitle">QR code</p>
                                        </div>
                                        <div class="col-md-6">
                                            <span class="qrCodeCss"><!--?xml version="1.0" encoding="UTF-8"?-->
<svg xmlns="http://www.w3.org/2000/svg" version="1.1" width="170" height="170" viewBox="0 0 170 170"><rect x="0" y="0" width="170" height="170" fill="#ffffff"></rect><g transform="scale(5.862)"><g transform="translate(0,0)"><path fill-rule="evenodd" d="M10 0L10 2L11 2L11 0ZM12 0L12 1L13 1L13 0ZM14 0L14 1L15 1L15 2L14 2L14 3L13 3L13 2L12 2L12 4L14 4L14 5L15 5L15 6L14 6L14 8L15 8L15 9L16 9L16 10L14 10L14 9L12 9L12 7L13 7L13 5L11 5L11 6L10 6L10 4L11 4L11 3L8 3L8 4L9 4L9 5L8 5L8 7L9 7L9 8L6 8L6 9L7 9L7 10L4 10L4 9L5 9L5 8L0 8L0 9L1 9L1 10L0 10L0 11L1 11L1 12L2 12L2 13L0 13L0 16L1 16L1 17L0 17L0 21L1 21L1 18L2 18L2 19L4 19L4 17L5 17L5 18L6 18L6 19L7 19L7 20L4 20L4 21L7 21L7 20L8 20L8 23L9 23L9 22L10 22L10 24L8 24L8 29L10 29L10 28L11 28L11 26L10 26L10 25L12 25L12 26L13 26L13 27L12 27L12 29L13 29L13 28L14 28L14 29L20 29L20 28L21 28L21 29L23 29L23 28L24 28L24 29L27 29L27 28L28 28L28 26L29 26L29 25L27 25L27 24L29 24L29 23L27 23L27 22L29 22L29 20L28 20L28 19L27 19L27 16L28 16L28 15L27 15L27 14L25 14L25 13L27 13L27 12L28 12L28 11L27 11L27 12L26 12L26 11L24 11L24 12L23 12L23 13L20 13L20 12L22 12L22 11L21 11L21 10L25 10L25 9L26 9L26 8L25 8L25 9L24 9L24 8L23 8L23 9L22 9L22 8L21 8L21 5L20 5L20 3L21 3L21 0L18 0L18 1L15 1L15 0ZM8 1L8 2L9 2L9 1ZM19 1L19 2L15 2L15 3L14 3L14 4L15 4L15 5L16 5L16 6L15 6L15 8L16 8L16 9L17 9L17 10L16 10L16 11L14 11L14 12L13 12L13 13L12 13L12 11L13 11L13 10L12 10L12 9L11 9L11 8L10 8L10 9L9 9L9 10L8 10L8 11L6 11L6 12L3 12L3 10L2 10L2 12L3 12L3 13L2 13L2 15L1 15L1 16L2 16L2 17L3 17L3 15L4 15L4 16L7 16L7 17L6 17L6 18L7 18L7 19L8 19L8 20L9 20L9 21L10 21L10 20L9 20L9 19L10 19L10 18L9 18L9 19L8 19L8 17L10 17L10 16L9 16L9 15L10 15L10 14L13 14L13 15L12 15L12 17L11 17L11 22L13 22L13 23L12 23L12 25L15 25L15 26L16 26L16 28L20 28L20 26L19 26L19 25L20 25L20 23L17 23L17 24L14 24L14 23L15 23L15 22L20 22L20 21L19 21L19 19L21 19L21 20L24 20L24 19L25 19L25 21L26 21L26 20L27 20L27 19L26 19L26 17L25 17L25 16L27 16L27 15L25 15L25 16L24 16L24 15L22 15L22 14L21 14L21 15L20 15L20 14L18 14L18 13L19 13L19 12L18 12L18 11L17 11L17 10L19 10L19 11L20 11L20 10L19 10L19 8L20 8L20 9L21 9L21 8L20 8L20 5L19 5L19 7L18 7L18 4L19 4L19 2L20 2L20 1ZM17 3L17 4L16 4L16 5L17 5L17 4L18 4L18 3ZM9 6L9 7L10 7L10 6ZM11 6L11 7L12 7L12 6ZM16 6L16 7L17 7L17 6ZM17 8L17 9L18 9L18 8ZM27 8L27 9L28 9L28 10L29 10L29 9L28 9L28 8ZM10 9L10 11L11 11L11 9ZM6 12L6 13L5 13L5 14L6 14L6 15L8 15L8 14L6 14L6 13L11 13L11 12ZM14 12L14 13L16 13L16 14L15 14L15 15L14 15L14 16L15 16L15 17L12 17L12 18L13 18L13 19L12 19L12 21L13 21L13 20L14 20L14 21L15 21L15 20L16 20L16 21L18 21L18 20L16 20L16 19L18 19L18 18L21 18L21 19L24 19L24 18L25 18L25 17L19 17L19 16L20 16L20 15L18 15L18 16L15 16L15 15L17 15L17 13L18 13L18 12ZM24 12L24 13L25 13L25 12ZM3 13L3 14L4 14L4 13ZM28 13L28 14L29 14L29 13ZM21 15L21 16L22 16L22 15ZM15 17L15 18L17 18L17 17ZM28 17L28 18L29 18L29 17ZM14 19L14 20L15 20L15 19ZM21 21L21 24L24 24L24 21ZM22 22L22 23L23 23L23 22ZM25 23L25 25L21 25L21 26L25 26L25 25L26 25L26 24L27 24L27 23ZM17 24L17 25L16 25L16 26L17 26L17 27L19 27L19 26L17 26L17 25L19 25L19 24ZM14 27L14 28L15 28L15 27ZM21 27L21 28L22 28L22 27ZM24 27L24 28L25 28L25 27ZM26 27L26 28L27 28L27 27ZM0 0L0 7L7 7L7 0ZM1 1L1 6L6 6L6 1ZM2 2L2 5L5 5L5 2ZM22 0L22 7L29 7L29 0ZM23 1L23 6L28 6L28 1ZM24 2L24 5L27 5L27 2ZM0 22L0 29L7 29L7 22ZM1 23L1 28L6 28L6 23ZM2 24L2 27L5 27L5 24Z" fill="#000000"></path></g></g></svg>
</span>
                                        </div>

                                    </div>
                                </div>

                            </div>
                            </div>
                        </div>
                        </div>


		    </div>


		  </div>
		</div>
	</div>
</div>




<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>
<script>
    var exampleModal = document.getElementById('exampleModal')
exampleModal.addEventListener('show.bs.modal', function (event) {
  // Button that triggered the modal
  var button = event.relatedTarget
  // Extract info from data-bs-* attributes
  var recipient = button.getAttribute('data-bs-whatever')
  // If necessary, you could initiate an AJAX request here
  // and then do the updating in a callback.
  //
  // Update the modal's content.
 // var modalTitle = exampleModal.querySelector('.modal-title')
  var modalBodyInput = exampleModal.querySelector('.modal-body input')

  //modalTitle.textContent = 'New message to ' + recipient
  //modalBodyInput.value = recipient
})
</script>


</body></html>
