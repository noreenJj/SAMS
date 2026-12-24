<?php
namespace App\Traits;

use App\Models\advice_note\advice_notes;
use App\Models\advice_note\particulars;
use App\Models\Collections\Bill;
use App\Models\Collections\OffFairBill;
use App\Models\Collections\PaymentDetails;
use App\Models\Logs\ApiLogs;
use App\Traits\IntergrationTraits;

trait BillingTrait
{

    use BillingJobsTrait;
    use IntergrationTraits;

    // id is an advice note id
     function CreateBill($id)
     {
        #---- IN FAIR BILL CREATION ---#
        if(advice_notes::where('advice_note_id',$id)->exists()){
            $particulars=particulars::leftJoin('advice_notes','particulars.advice_note_id','=','advice_notes.advice_note_id')
            ->where('particulars.advice_note_id',$id)->get();
            $currency='Null';
            $total_amount=0;
            foreach ($particulars as $item) { $total_amount=round($total_amount+($item->cost_for_one_particular*$item->particular_quantity),2); $currency=$item->type_of_currency; }
            $vat=0; // default vat is zero.  
            if ($total_amount>0) {
                if($item->contain_vat>0){ $vat=round($total_amount*0.18,2); $total_amount=round($total_amount+$vat,2); } // VAT + AMOUNT
            }
            $note = advice_notes::findOrFail($id);
            if ($note->with_holding_tax > $vat) {
                throw new \DomainException('Withholding exceeds the recalculated VAT.');
            }
            $total_amount = round($total_amount - $note->with_holding_tax, 2);
            $note->update([ 'total_amount'=>$total_amount,'balance'=>$total_amount,'currency'=>$currency,'total_vat_amount'=>$vat ]); // adding bills details to invoice
        }
        #---- END IN FAIR BILL CREATION ---#
    }


    // methode to generate invoice
    function GenerateInvoice($id){
        $total_amount=0;
        $particulars=particulars::leftJoin('advice_notes','particulars.advice_note_id','=','advice_notes.advice_note_id')
        ->leftJoin('events','advice_notes.event','=','events.event_id')
        ->leftJoin('companies','advice_notes.company_id','=','companies.companyID')
        ->where('advice_note_status','!=','CENCELED')
        ->where('particulars.advice_note_id',$id)
        ->get([ 'particulars.advice_note_id','gfs_code','particular_quantity','cost_for_one_particular', 'currency',
        'advice_notes.with_holding_tax','event_name','advice_note_deadline','sp_customer_no','contain_vat','payment_mode' ]);

        foreach ($particulars as $value)
         {
          $total_amount=round($total_amount+($value->particular_quantity*$value->cost_for_one_particular),2);
          $currency=$value->currency;
          $amount=round($value->particular_quantity*$value->cost_for_one_particular,2);
          $items[]=['item_code'=>$value->gfs_code,'amount'=>round($amount,2)]; // ITEMS

           $valueWithheld = $value->with_holding_tax;
           $vat=$value->contain_vat; // get VAT status

            $sp_customer_no=$value->sp_customer_no;
            $advice_note_deadline=date('d-m-Y',strtotime($value->advice_note_deadline));
            $descriptions='Being charged for the '.$value->event_name; $payment_mode=1;  #$value->payment_mode
        }

        #------------SUM ARRAY WITH THE SAME GFS CODE -----------#
        $result = array_reduce($items, function($carry, $item)
        {
            if(!isset($carry[$item['item_code']]))
            {
                $carry[$item['item_code']] = ['item_code'=>$item['item_code'],'amount'=>$item['amount']];
            }
            else
            {
                $carry[$item['item_code']]['amount'] += $item['amount'];
            }
            return $carry;
        });

        foreach ($result as $key => $value)
        {
            $joint[]=['item_code'=> $value['item_code'],'amount'=>$value['amount']]; // SUMMED ITEMS ARRAY
        }
        $items=$joint;  // assigning value to items variable
        #--------------- END OF NEW ARRAY ----------- #

        $data=array('customer_no'=>$sp_customer_no,'amount'=>$total_amount,'currency'=>$currency,
            'reference'=>$id,'withholding_tax'=>(float) $valueWithheld,'taxable'=>$vat,'payment_mode'=>1,
            'expire_date'=>$advice_note_deadline,'items'=>$items,'description'=>$descriptions,); // data array must be of this type to get control number

        ######### SAVE JSON TO DATABASE ###############
        #END SAVING JSON TO DATABASE ##################
        $this->RequestInvoiceToBilling($id,$data); // requesting invoice to billing
        

    }

    // end of generating invoice



    // function to update balance in bills table
    function updateBillWithPayments($reference)
    {
        // from DITF
        $bills=Bill::where('advice_note_id',$reference)->get();
        $i=0;
        foreach ($bills as $value) {
            $total_amount=$value->total_amount;
            $bill_id=$value->bill_id;
            $i++;
        }

        // from off fair
        $off_fair_bills=OffFairBill::where('advice_note_id',$reference)->get();
        foreach ($off_fair_bills as $value) {
            $total_amount=$value->total_amount;
            $bill_id=$value->bill_id;
        }

            $amount_paid=0;
            $payments=PaymentDetails::where('advice_note_id',$reference)->get();
            foreach ($payments as $item) {
                $amount_paid=$amount_paid+$item->amount_paid;
            }

            $balance=$total_amount - $amount_paid; // calculate bill balance

            if($i==0){
                OffFairBill::find($bill_id)->update(['balance'=>$balance]); // update balance to off fair bills
            }
            else{
                Bill::find($bill_id)->update(['balance'=>$balance]); // update bill balance
            }

    }
    // end of methode to update balance in bills table


}

//
