<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css" integrity="sha384-zCbKRCUGaJDkqS1kPbPd7TveP5iyJE0EjAuZQTgFLD2ylzuqKfdKlfG/eSrtxUkn" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>crud-Operation</title>
  </head>

  <body>
    <div ng-app="crudApp" ng-controller="crudCtrl" style="padding:30px;">
        <div class="row">
            <div class="col-lg-12">
                <div class="widget blue">
                    <div class="heading" style="text-align:center;padding:15px;font-size:25px;">
                        <span class="widget-caption">User Registration Form </span>
                    </div>
                </div>
                <div ng-if="hidaddbtn" class="text-center  mt-3 d-flex justify-content-end" style="padding-right:40px; margin-bottom:20px;">
                    <button type="button" class="btn btn-info btn-md" ng-click="addBtn()"> +ADD  </button>
                </div>
                <div id="table-scroll" class="table-scroll" ng-if="hidediv">
                    <div class="card1">
                        <div class="card-body " style="margin-top:20px;">
                            <form name="myform" enctype="multipart/form-data">
                                <div class="mb-3 ml-2 mr-4 row">
                                    <div class="form-group col-md-3">
                                        <label>FirstName</label>
                                        <input type="text" name="firstname" class="form-control" placeholder="Firstname" ng-model="userData.firstname" required="">
                                        <span ng-show="myform.firstname.$touched">
                                            <span ng-show="myform.firstname.$error.required" style="color: red;">Please fill the fields</span>
                                        </span>

                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>LastName</label>
                                        <input type="text" name="lastname" class="form-control" placeholder="Lastname" ng-model="userData.lastname" required="">
                                        <span ng-show="myform.lastname.$touched ">
                                            <span ng-show="myform.lastname.$error.required" style="color: red;">Please fill the fields</span>
                                        </span>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>Email-id</label>
                                        <input type="text" name="email" id="email" class="form-control" ng-pattern="/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/" placeholder="Email-id" ng-model="userData.email" ng-blur="checkoutdata('email')" required="">
                                        <span ng-show="myform.email.$error.pattern" style="color: red;">Please Enter Valid Email</span>
                                        <span ng-show="myform.email.$touched ">
                                            <span ng-show="myform.email.$error.required" style="color: red;">Please fill the fields</span>
                                        </span>

                                        <p class="error" ng-if="dataCheckemail" style="color: red;">Email-id Already Exist</p>
                                    </div>

                                    <div class="form-group col-md-3">
                                        <label>Contact No.</label>
                                        <input type="text" name="contactno" id="contactno" class="form-control" placeholder="Contact no." ng-pattern="/^[1-9]{1}[0-9]{9}$/" ng-model="userData.contactno" ng-blur="checkoutdata('contactno')" required="">
                                        <span ng-show="myform.contactno.$error.pattern" style="color: red;">Only 10 numbers Accepted</span>

                                        <span ng-show="myform.contactno.$touched ">
                                            <span ng-show="myform.contactno.$error.required" style="color: red;">Please fill the fields</span>
                                        </span>

                                        <p class="error" ng-if="dataCheckcontactno" style="color: red;">Contact No. Already Exist</p>
                                    </div>

                                    <div class="form-group col-md-3">
                                        <label>Date of Birth</label>
                                        <input type="text" name="dob" class="form-control" placeholder="Date of birth" ng-model="userData.dob" required="">
                                        <span ng-show="myform.dob.$touched ">
                                            <span ng-show="myform.dob.$error.required" style="color: red;">Please fill the fields</span>
                                        </span>

                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>Address</label>
                                        <input type="text" name="address" class="form-control" placeholder="Address" ng-model="userData.address" required="">
                                        <span ng-show="myform.address.$touched ">
                                            <span ng-show="myform.address.$error.required" style="color: red;">Please fill the fields</span>
                                        </span>
                                    </div>


                                    <div class="form-group col-md-3">
                                        <label for="gender">Gender</label>
                                        <select class="form-control" name="gender" ng-model="userData.gender" required="">
                                            <option value="" selected>Select a Gender</option>
                                            <option value="male">- Male -</option>
                                            <option value="female">- Female -</option>
                                            <option value="other">- Other -</option>
                                        </select>
                                    </div>


                                    <div class="form-group col-md-3">
                                        <label for="file">Select file:</label>
                                        <input type="file" name="filepath" id="filepath" ng-model="userData.filepath">
                                    </div>


                                    <div class="text-center  mt-3 d-flex justify-content-end">
                                        <button type="button" class="btn btn-primary" ng-disabled="myform.$error.required || myform.$invalid || dataCheckemail || dataCheckcontactno" ng-click="saveInputData();"> {{button}} </button>
                                        <button type="btn" class="btn btn-primary ml-3" ng-click="cancelInputData();" id="">{{cancelButton}}</button>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-12 col-sm-6 col-xs-12">
            <div class="widget blue">
                <div id="table-scroll" class="table-scroll">
                    <div class="row">
                        <div class="row">
                            <div class="col-sm-12">
                                <table class="table table-bordered">
                                    <tr>
                                        <th> Sr. No. </th>
                                        <th> FirstName </th>
                                        <th> LastName </th>
                                        <th> Date of Birth </th>
                                        <th> Address </th>
                                        <th> Contact No. </th>
                                        <th> Email-id </th>
                                        <th> Gender </th>
                                        <th> filepath </th>
                                        <th> Action </th>
                                    </tr>
                                    <tr ng-repeat="list in cruddata">
                                        <td>{{$index+1}}</td>
                                        <td>{{list.firstname}}</td>
                                        <td>{{list.lastname}}</td>
                                        <td>{{list.dob}}</td>
                                        <td>{{list.address}}</td>
                                        <td>{{list.contactno}}</td>
                                        <td>{{list.email}}</td>
                                        <td>{{list.gender}}</td>
                                        <td>
                                            <a href="<?php echo base_url('uploads/') ?>{{list.filepath}}" target="_blank">View</a>
                                        </td>

                                        <td>
                                            <button type="button" class="btn btn-info btn-md" data-toggle="modal" data-target="#bid_avaibility" ng-click="editInputData(list.id)"><i class="fa fa-file-upload"></i> Edit </button>
                                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#bid_avaibility" ng-click="deleteInputData(list.id)"><i class="fa fa-file-upload"></i> Delete </button>
                                        </td>

                                    </tr>
                                    <tr>
                                        <td ng-if="cruddata.length == 0" colspan="10">No Data Found</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="./JS/libarary/angular.js"></script>
    <script src="./JS/libarary/angular.min.js"></script>
    <script src="./JS/libarary/ui-bootstrap-tpls-2.5.0.min.js"></script>
    <!-- for loading Js controllers -->
    <script src="./JS/controller/crudCtrl.js"></script>

   </body>

   
   </html>