@extends('theme')
@section('contenu')

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Add Card</h4>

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

                                        

                                            <form action="/ajouter-card" method="POST">
                                            
                                            @csrf

                                            <div class="row">
                                            nput type="file" id="profilePictureInput"  name="ProfilePicture" accept="image/*" style="display: none;">

<label for="profilePictureInput" class="file-upload-label">
    <span class="plus-icon">+</span> Profile Picture
</label>
<button id="clearProfilePictureButton" class="suppBtn_rbk" style="display: none;">X</button>
</div>
<div id="profilePictureContainer" class="imgStyle" style="display: none;">

</div>

</div>




<div class="col-md-4">
<div class="form-group">

<input type="file" id="companyLogoInput" name="CompanyLogo" accept="image/*" style="display: none;">
<label for="companyLogoInput" class="file-upload-label">
    <span class="plus-icon">+</span> Company Logo</label>
<button id="clearCompanyLogoButton" class="suppBtn_rbk" style="display: none;">X</button>
</div>
<div id="companyLogoContainer" class="imgStyle" style="display: none;">

</div>


</div>

<div class="col-md-4">
<div class="form-group">

<input type="file" id="coverPhotoInput" name="CoverPhoto" accept="image/*" style="display: none;">
<label for="coverPhotoInput" class="file-upload-label">
    <span class="plus-icon">+</span> Cover photo
</label>
<button id="clearCoverPhotoButton" class="suppBtn_rbk" style="display: none;">X</button>
</div>
<div id="coverPhotoContainer" class="imgStyle" style="display: none;">

</div>
                           <div class="col-xxl-12 col-md-6">
                            <div >
                             <label for="labelInput" class="form-label">Job Title</label>
                             <input type="text" class="form-control" id="labelInput" name="JobTitle">
                            </div>
                           </div>

                        <div class="col-xxl-12 col-md-6">
                         <div>
                          <label for="basiInput" class="form-label">Departement</label>
                          <input type="text" class="form-control" id="basiInput" name="Departement">
                          </div>
                        </div>

                         <div class="col-xxl-12 col-md-6">
                           <div>
                            <label for="basiInput" class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="basiInput" name="CompanyName">
                           </div>
                        </div>
 
                       <div class="col-xxl-12 col-md-6">
                        <div>
                         <label for="basiInput" class="form-label">Phone</label>
                         <input type="text" class="form-control" id="basiInput" name="Phone">
                       </div>
                      </div>

                     <div class="col-xxl-12 col-md-6">
                      <div>
                        <label for="companyURL" class="form-label">URL company</label>
                        <input type="text" class="form-control" id="companyURL" name="URLCompany" placeholder="https://www.example.com">
                      </div>
                      </div>
                     <div class="col-xxl-12 col-md-6">
                            <div>
                                <label for="emailInput" class="form-label">Mail</label>
                                <input type="email" class="form-control" id="emailInput" name="Mail">
                            </div>
                        </div>
                     <div class="col-xxl-12 col-md-6">
                      <div>
                       <label for="labelInput" class="form-label">Address</label>
                       <input type="text" class="form-control" id="labelInput" name="Address">
                     </div>
                     </div>
                     <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="passwordInput" class="form-label">Password</label>
                                <input type="password" class="form-control" id="passwordInput" name="Password">
                            </div>
                        </div>

                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="colorInput" class="form-label">Color</label>
                                <input type="color" class="form-control" id="colorInput" name="Color">
                            </div>
                        </div>
                        <div class="col-xxl-6 col-md-12">
                                    
                                    <div>
                                        <label for="fontSelector">police </label>
                                        <select id="fontSelector" class="form-control" name="police">
                                            <option value="Arial">Arial</option>
                                            <option value="Times New Roman">Times New Roman</option>
                                            <option value="Verdana">Verdana</option>
                                            <!-- Ajoutez d'autres polices selon vos besoins -->
                                        </select>
                                    </div>
                            
                            </div>

                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="facebookLinkInput" class="form-label">FB Link</label>
                                <input type="text" class="form-control" id="facebookLinkInput" name="FBLink">
                            </div>
                        </div>

                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="instagramLinkInput" class="form-label">Instagram Link</label>
                                <input type="text" class="form-control" id="instagramLinkInput" name="InstagramLink">
                            </div>
                        </div>

                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="xLinkInput" class="form-label">X Link</label>
                                <input type="text" class="form-control" id="xLinkInput" name="XLink">
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="LinkedInLinkInput" class="form-label">LinkedIn Link</label>
                                <input type="text" class="form-control" id="xLinkInput" name="LinkedInLink">
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="githubLinkInput" class="form-label">Github Link</label>
                                <input type="text" class="form-control" id="githubLinkInput" name="GithubLink">
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-6">
                            <div class="mb-3">
                                <label for="gitlabLinkInput" class="form-label">Gitlab Link</label>
                                <input type="text" class="form-control" id="gitlabLinkInput" name="GitlabLink">
                            </div>
                        </div>
                        

                    

                    <div class="col-xxl-6 col-md-6">
                     <button type="submit" class="btn btn-primary">Add</button>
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

             