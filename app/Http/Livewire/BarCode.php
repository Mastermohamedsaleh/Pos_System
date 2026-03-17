<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Prodect;
use App\Models\CashVaultLog;
use App\Models\Client;
use Illuminate\Support\Facades\DB;

class BarCode extends Component
{

    
    public $barcode = '';
    public $items = [];   
    public $totalPrice = 0;
 
    public $client_id = null;
    public $client_search = '';
    public $clients = [];   


    public function render()
    { 
        return view('livewire.bar-code');
    }


    // To Get All Clients
    public function updatedClientSearch()
    { 
      $this->clients = Client::where('name', 'like', '%' . $this->client_search . '%')
                           ->orWhere('phone', 'like', '%' . $this->client_search . '%')
                           ->get();
     }


     public function selectClient($id, $name)
    {
      $this->client_id = $id;
      $this->client_search = $name;
      $this->clients = []; // cancle Select after Choose  
    }



    public function updatedItems()
    {
        $this->calculateTotal();
    }




    public function updatedBarcode()
    {
        $product = Prodect::where('barcode', $this->barcode)->first();
        if ($product) {
            $this->addProduct($product);
            $this->barcode = '';     
        }
    }

    public function addProduct($product)
    {
        if (isset($this->items[$product->id])) {
            $this->items[$product->id]['quantity']++;
        } else {
            $this->items[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->sale_price,
                'quantity' => 1,
                'code' => $product->barcode,
            ];
        }
        $this->calculateTotal();
    }

    public function removeItem($productId)
    {
        if (isset($this->items[$productId])) {
            unset($this->items[$productId]);
            $this->calculateTotal();      
        }
    }

    public function calculateTotal()
    {
        $this->totalPrice = 0;
        foreach ($this->items as $item) {
            $this->totalPrice += ($item['price'] * $item['quantity']);
        }
    }
  
    
 
    //  Proceess Save Order 
    public function saveOrder()
    { 
          if (empty($this->items)) return;
          try {
          DB::transaction(function () {
             Order::create([
                'client_id' => $this->client_id,
                'total_price' => $this->totalPrice,
             ]);
            
          foreach ($this->items as $item) {
                    $order->products()->attach($item['id'], [
                        'quantity' => $item['quantity'],
                        'price' => $item['price']
                    ]);
              Prodect::find($item['id'])->decrement('stock', $item['quantity']);
          }

              // Update CashVaultLog
                $vault = CashVaultLog::whereDate('created_at', now()->toDateString())->first();
                if ($vault) {
                    $vault->increment('amount', $this->totalPrice);
                } else {
                    CashVaultLog::create(['amount' => $this->totalPrice, 'type' => 'income']);
                }

                $this->reset();
                session()->flash('success', 'تم حفظ العملية بنجاح!');
          });

          }catch(\Exception $e){
               session()->flash('error', 'خطأ: ' . $e->getMessage());     
          }

    }



 

   


}
