<?php

namespace App\Livewire\Landing\Partials;

use Livewire\Component;

use App\Lib\Communication;
use ShareButtons;

use Auth;
use App\Models\Vendor;
use App\Models\VendorLike;
use App\Models\Message;
use App\Models\MessageThread;
use App\Models\Product;

class ShareBlock extends Component
{
    public $vendor_id, $view_type;
    public $vendor = [];
    public $link;

    public $name, $surname, $email, $contact_number, $message;

    public $product_id;

    public Product $product;
    public array $shareLinks = [];
    public string $shareText = '';
    public string $productUrl = '';
    public string $vendor_url = '';

    public function mount($vendor_id, $type, $product_id = null){
        $this->vendor_id = $vendor_id;
        $this->view_type = $type;
        $this->vendor = Vendor::find($vendor_id);
        if($type == "product-detail" && $product_id){
            $this->link = url('shop/product/'.$product_id);

            $this->product = Product::find($product_id);

            $img_url = $this->product->images->first()->image_url;
            $this->productUrl = url('shop/product/'.$this->product->id);
            $formattedPrice = 'R' . number_format($this->product->item_price, 2);
            $this->shareText = "{$this->product->item_name} - {$formattedPrice}";
            $thumbnailUrl = asset('storage/' . $img_url);

            $this->shareLinks = ShareButtons::page($this->productUrl, $this->shareText)
                ->whatsapp()
                ->facebook()
                ->twitter()
                ->linkedin()
                // ->pinterest(['media' => $thumbnailUrl])
                ->getRawLinks();
        }
        else{
            $this->shareText = $this->vendor->name;
            $this->vendor_url =  url($this->vendor->url_name);
            $this->shareLinks = ShareButtons::page($this->vendor_url, $this->shareText)
                ->whatsapp()
                ->facebook()
                ->twitter()
                ->linkedin()
                // ->pinterest(['media' => $thumbnailUrl])
                ->getRawLinks();
        }
    }

    public function redirectToLogin($page){
        return redirect()->guest(route($page));
    }

    public function likeVendor(){
        $lk = VendorLike::where('user_id', Auth::user()->id)->where('vendor_id', $this->vendor->id)->first();
        if($lk){
            $lk->delete();
        }
        else{
            VendorLike::create([
                'user_id' => Auth::user()->id,
                'vendor_id' => $this->vendor->id
            ]);
        }
    }

    public function saveMessage(){
        if(Auth::guest()){
            $rules = [
                'name' => 'required', 
                'surname' => 'required', 
                'email' => 'required', 
                'contact_number' => 'required',
                'message' => 'required',
            ];
        }
        else{
            $rules = [
                'message' => 'required'
            ];
        }
        $this->validate($rules);

        $thread = new MessageThread();
        $thread->user_1 = $this->vendor->user->id;
        if(Auth::user()){
            $thread->user_2 = Auth::user()->id;
        }
        $thread->name = $this->name;
        $thread->surname = $this->surname;
        $thread->email = $this->email;
        $thread->contact_number = $this->contact_number;
        $thread->save();
        
        $msg = new Message();
        $msg->message_thread_id = $thread->id;
        if(Auth::user()){
            $msg->user_id = Auth::user()->id;
        }
        $msg->message = $this->message;
        $msg->save();

        $this->notify();
        
        $this->dispatch('message-sent');
    }

    public function notify(){
        $comm = new Communication();
        
        $from = Auth::user()->vendor->name;

        $body = "You have a new message from ".$from;

        $data = [
            'to' => $this->vendor->user->email,
            'name' => $this->vendor->name,
            'subject' => 'New message',
            'title' => null,
            'message_body' => $body,
            'cta' => true,
            'cta_text' => 'View Message',
            'cta_url' => url('messages'),
            'after_cta_body' => null,
        ];
        $comm->sendMail($data);
    }

    public function copyLink(){
        if($this->vendor){
            $link = $this->link;
            $this->dispatch('copy-link', link: $link);
        }
    }

    public function render(){
        return view('livewire.landing.partials.share-block');
    }
}
