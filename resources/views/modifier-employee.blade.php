@extends('theme')
@section('contenu')

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Edit Employee</h4>

                                    <div class="page-title-right">
                                        
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                        

                                            <form action="/updateEmployee" method="POST">
                                            
                                            @csrf
                                            <input type="hidden" name="id" value="{{$data->id}}"> 

                                            <div class="row">
                                      <div class="col-xxl-12 col-md-6">
                                
                                      <label for="profilePicture" class="form-label">Profile Picture</label>
                                    <input type="file" class="form-control" id="profilePicture" name="ProfilePicture" value="{{$data->ProfilePicture}}"> 
                                 </div>
                                  </div>
    

                             <div class="col-xxl-12 col-md-6">
                                <div>
                                   <label for="companyLogo" class="form-label">Company Logo</label>
                                   <input type="file" class="form-control" id="companyLogo" name="CompanyLogo" value="{{$data->CompanyLogo}}">
                                </div>
                             </div>

                            <div class="col-xxl-12 col-md-6">
                            <div>
                             <label for="coverPhoto" class="form-label">Cover Photo</label>
                             <input type="file" class="form-control" id="coverPhoto" name="CoverPhoto" value="{{$data->CoverPhoto}}">
                           </div>
                           </div>

                           <div class="col-xxl-12 col-md-6">
                            <div >
                             <label for="labelInput" class="form-label">Job Title</label>
                             <input type="text" class="form-control" id="labelInput" name="JobTitle" value="{{$data->JobTitle}}">
                            </div>
                           </div>

                        <div class="col-xxl-12 col-md-6">
                         <div>
                          <label for="basiInput" class="form-label">Departement</label>
                          <input type="text" class="form-control" id="basiInput" name="Departement" value="{{$data->Departement}}">
                          </div>
                        </div>

                         <div class="col-xxl-12 col-md-6">
                           <div>
                            <label for="basiInput" class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="basiInput" name="CompanyName" value="{{$data->CompanyName}}">
                           </div>
                        </div>
 
                       <div class="col-xxl-12 col-md-6">
                        <div>
                         <label for="basiInput" class="form-label">Phone</label>
                         <input type="text" class="form-control" id="basiInput" name="Phone" value="{{$data->Phone}}">
                       </div>
                      </div>

                     <div class="col-xxl-12 col-md-6">
                      <div>
                        <label for="companyURL" class="form-label">URL company</label>
                        <input type="text" class="form-control" id="companyURL" name="URLCompany" placeholder="https://www.example.com" value="{{$data->URLCompany}}">
                      </div>
                      </div>
                     <div class="col-xxl-12 col-md-6">
                            <div>
                                <label for="emailInput" class="form-label">Mail</label>
                                <input type="email" class="form-control" id="emailInput" name="Mail" value="{{$data->email}}">
                            </div>
                        </div>
                     <div class="col-xxl-12 col-md-6">
                      <div>
                       <label for="labelInput" class="form-label">Address</label>
                       <input type="text" class="form-control" id="labelInput" name="Address" value="{{$data->Address}}">
                     </div>
                     </div>
                     <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="passwordInput" class="form-label">Password</label>
                                <input type="password" class="form-control" id="passwordInput" name="Password" value="{{$data->Password}}">
                            </div>
                        </div>

                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="colorInput" class="form-label">Color</label>
                                <input type="color" class="form-control" id="colorInput" name="Color" value="{{$data->Color}}">
                            </div>
                        </div>
                        <div class="col-xxl-6 col-md-12">
                                    
                                    <div>
                                        <label for="fontSelector">police </label>
                                        <select id="fontSelector" class="form-control" name="police" value="{{$data->police}}">
                                            <option value="Arial">Arial</option>
                                            <option value="Times New Roman">Times New Roman</option>
                                            <option value="Verdana">Verdana</option>
                                            <option value="Lato">Lato</option>
                                            <option value="Georgia">Georgia</option>
                                            <option value="Roboto">Roboto</option>
                                            <!-- Ajoutez d'autres polices selon vos besoins -->
                                        </select>
                                    </div>
                            
                            </div>

                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="facebookLinkInput" class="form-label">Facebook Link</label>
                                <input type="text" class="form-control" id="facebookLinkInput" name="FacebookLink" value="{{$data->FacebookLink}}">
                            </div>
                        </div>

                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="instagramLinkInput" class="form-label">Instagram Link</label>
                                <input type="text" class="form-control" id="instagramLinkInput" name="InstagramLink" value="{{$data->InstagramLink}}">
                            </div>
                        </div>

                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="xLinkInput" class="form-label">X Link</label>
                                <input type="text" class="form-control" id="xLinkInput" name="XLink" value="{{$data->XLink}}">
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="LinkedInLinkInput" class="form-label">LinkedIn Link</label>
                                <input type="text" class="form-control" id="xLinkInput" name="LinkedInLink"value="{{$data->LinkedInLink}}">
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="YoutubeLinkInput" class="form-label">Youtube Link</label>
                                <input type="text" class="form-control" id="YoutubeInput" name="YoutubeLink" value="{{$data->YoutubeLink}}">
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="snapchatLinkInput" class="form-label">Snapchat Link</label>
                                <input type="text" class="form-control" id="SnapchatInput" name="SnapchatLink" value="{{$data->SnapchatLink}}">
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="TikTokLinkInput" class="form-label">TikTok Link</label>
                                <input type="text" class="form-control" id="TikTokInput" name="TikTokLink" value="{{$data->TikTokLink}}">
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="twitchLinkInput" class="form-label">Twitch Link</label>
                                <input type="text" class="form-control" id="TwitchInput" name="TwitchLink" value="{{$data->TwitchLink}}">
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="yelpLinkInput" class="form-label">Yelp Link</label>
                                <input type="text" class="form-control" id="YelpInput" name="YelpLink" value="{{$data->YelpLink}}">
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="DiscordLinkInput" class="form-label">Discord Link</label>
                                <input type="text" class="form-control" id="DiscordInput" name="DiscordLink" value="{{$data->DiscordLink}}">
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="TikTokLinkInput" class="form-label">Telegram Link</label>
                                <input type="text" class="form-control" id="TikTokInput" name="TelegramLink" value="{{$data->TelegramLink}}">
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="SkypeLinkInput" class="form-label">Skype Link</label>
                                <input type="text" class="form-control" id="SkypeInput" name="SkypeLink" value="{{$data->SkypeLink}}">
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="githubLinkInput" class="form-label">Github Link</label>
                                <input type="text" class="form-control" id="githubLinkInput" name="GithubLink" value="{{$data->GithubLink}}">
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="gitlabLinkInput" class="form-label">Gitlab Link</label>
                                <input type="text" class="form-control" id="gitlabLinkInput" name="GitlabLink"value="{{$data->GitlabLink}}">
                            </div>
                        </div>
                        

                    

                    <div class="col-xxl-6 col-md-6">
                     <button type="submit" class="btn btn-primary">Edit</button>
                    </div>
                    </div>

                                                </datalist>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div>
                        <!-- end row -->

                    
                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->
                @endsection

             