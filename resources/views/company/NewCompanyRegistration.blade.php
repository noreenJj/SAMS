 <!-- Main charts -->
 <style>
     .companyReg:hover {
         background-color: rgba(47, 214, 214, 0.116);
     }
 </style>

 <div class="row bg-white" style="border:2px solid rgba(47, 214, 214, 0.63);">
     <div class="col-lg-12">
         <div class="newCompany">
             <div class=" row form-group companyReg">
                 <div class="media-link cursor-pointer p-5" data-toggle="collapse" data-target="#newCompany"
                     style="border: 1px solid rgb(213, 238, 235)">
                     <h5>
                         <div class="media-left"><i class=" icon-plus-circle2 text-primary" style="font-size:20px"></i>
                         </div>
                         <div class="media-body">
                             <div class="media-heading text-bold text-primary" style="font-size: 2vmin">You don't have registered your Company or
                                 institution to
                                 TanTrade? Register Now    
                                </div>
                             <span class="text-muted" style="font-size: 2vmin">Click here to proceed with registration</span>
                         </div>
                         <div class="media-right media-middle text-nowrap">
                             <i class=" icon-arrow-right13 text-bold text-primary display-block"></i>
                         </div>
                     </h5>
                 </div>

                 <div class="collapse" id="newCompany">
                     <div class="contact-details">
                         <ul class="list-extended list-unstyled list-icons">


                             <div class=" row form-group">
                                 <div class=" col-md-12">
                                     <label>Company or Institution Originality<i class=" text-danger">*</i></label>
                                     <select class=" form-control" id="originality">
                                         <option value="">Select your company originality </option>
                                         <option value="1">Tanzania (Local Company / Institution)</option>
                                         <option value="0">Other Country (Foreign Company / Institution)</option>
                                     </select>
                                 </div>

                             </div>

                             <div class="row form-group" id="foreignCompany">
                                
                                 <div class="col-lg-12">
                                     <div class="checkbox">
                                         <a class="btn-rounded btn text-bold"
                                             style="border:1px solid rgb(205, 223, 223);"
                                             href="{{ route('companies.create') }}">
                                             Click here to register company <i class=" icon-arrow-right13"></i>
                                         </a>
                                     </div>
                                 </div>
                             </div>

                             <div class="row form-group" id="localCompany">
                                 
                                 <div class="col-lg-6">
                                     <div class="checkbox">
                                         <label>
                                             <input type="checkbox" id="TSRN" class="control-primary">
                                             Register with TanTrade Service Registration Number (TSRN) ?
                                         </label>
                                     </div>
                                 </div>



                                 <div class="col-lg-6">
                                     <div class="checkbox">
                                         <label>
                                             <input type="checkbox" id="TIN" class="control-primary"
                                                 name="TIN">
                                             Register with TIN Number ?
                                         </label>
                                     </div>
                                 </div>
                             </div>
                         </ul>
                     </div>
                 </div>


             </div>

             <div class=" form-group">
                 <div class=" row" id="TSRNFIELD" style="display: none;">
                     <div class=" col-md-10 form-group">
                         <form action="{{ route('company_profile', ['companyId' => date('dmd')]) }}" method="post"
                             id="registerWithTsrn">@csrf
                             @method('GET')
                             <input type="text" name="TSRN" placeholder="TanTrade Service Registration Number"
                                 class=" form-control">
                         </form>
                     </div>
                     <div class=" col-md-2 form-group text-center">
                         <button class=" btn btn-rounded btn-primary btn-ladda btn-ladda-spinner"
                             onclick=" event.preventDefault();document.getElementById('registerWithTsrn').submit();">
                             Continue with Registration
                             <i class=" icon-arrow-right13"></i></button>

                     </div>
                 </div>

                 {{-- <div class=" row" id="brnField" style="display: none;">
                     <div class=" col-md-10 form-group">
                         <form action="{{ route('company_profile', ['companyId' => date('dmd')]) }}" method="post"
                             id="registerWithBrn">@csrf
                             @method('GET')
                             <input type="text" name="BRN" placeholder="Enter business Registration Number"
                                 class=" form-control">
                         </form>
                     </div>
                     <div class=" col-md-2 form-group">
                         <button class=" btn btn-rounded btn-primary btn-ladda btn-ladda-spinner"
                             onclick=" event.preventDefault();document.getElementById('registerWithBrn').submit();">Load
                             Information</button>

                     </div>
                 </div> --}}

                 <div class=" row" id="tinField" style="display: none;">
                     <div class=" col-md-10 form-group">
                         <form action="{{ route('company_profile', ['companyId' => date('dmd')]) }}" method="post"
                             id="registerWithTin">@csrf
                             @method('GET')
                             <input type="text" name="TIN" placeholder="Enter Tax Identification Number"
                                 class=" form-control" id="numberInput" maxlength="9" title="Please enter only numbers and up to 9 digits.">
                         </form>
                     </div>
                     <div class=" col-md-2 form-group">
                         <button class=" btn btn-rounded btn-primary btn-ladda btn-ladda-spinner"
                             onclick=" event.preventDefault();document.getElementById('registerWithTin').submit();">Continue
                             with Registration
                             <i class=" icon-arrow-right13"></i></button>

                     </div>
                 </div>
             </div>

         </div>
     </div>
 </div>
 <!-- /main charts -->

 <script>
     const checkboxTSRN = document.getElementById('TSRN');
     const TSRNDiv = document.getElementById('TSRNFIELD');

     const checkboxTIN = document.getElementById('TIN');
     const TINDiv = document.getElementById('tinField');

     checkboxTSRN.addEventListener('change', function() {
         if (this.checked) {
             TSRNDiv.style.display = 'block'; // Show the div
             TINDiv.style.display = 'none';
         } else {
             TSRNDiv.style.display = 'none'; // Hide the div
         }
     });

     checkboxTIN.addEventListener('change', function() {
         if (this.checked) {
             TINDiv.style.display = 'block'; // Show the div
             TSRNDiv.style.display = 'none';
             //  BRNDiv.style.display = 'none'; // Hide the div
         } else {
             TINDiv.style.display = 'none'; // Hide the div
         }
     });
 </script>

 <script>
     $("#foreignCompany").hide();
     $("#localCompany").hide();
     $("#originality").change(function() {
         if ($(this).val() == "0") { //for functional Halls
             $("#foreignCompany").show();
             $("#localCompany").hide();
         }
         if ($(this).val() == "1") {
             $("#localCompany").show();
             $("#foreignCompany").hide();

         }
     });
 </script>

<script>  
    document.getElementById('numberInput').addEventListener('keypress', function(event) {  
        const char = String.fromCharCode(event.which);  
        if (!/^[0-9]+$/.test(char)) {  
            event.preventDefault(); // Prevent input if it's not a number  
        }  
    });  
    
    </script>  