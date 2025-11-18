<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Coupon;
use App\Models\Design;
use App\Models\DesignOption;
use App\Models\DesignOptionSelection;
use App\Models\Invoice;
use App\Models\Measurement;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Database\Seeder;

class KanduraDataSeeder extends Seeder
{
    public function run()
    {
        
        $collarType = DesignOption::factory()->create(['name' => 'Mandarin Collar', 'type' => 'collar']);
        $sleeveType = DesignOption::factory()->create(['name' => 'Standard Cuff', 'type' => 'sleeve']);
        $pocketType = DesignOption::factory()->create(['name' => 'Side Pocket', 'type' => 'pocket']);
        DesignOption::factory(5)->create(); 

        
        Coupon::factory()->create(['code' => 'WELCOME10', 'discount_percentage' => 10]);
        Coupon::factory()->create(['code' => 'KSA94', 'discount_percentage' => 15, 'expires_at' => now()->addDays(3)]);
        Coupon::factory(3)->create(); 

        
        $users = User::where('role', 'user')->get();

        foreach ($users as $user) {
            
            
            Address::factory(rand(1, 3))->create(['user_id' => $user->id]);
            $measurement = Measurement::factory()->create(['user_id' => $user->id]);
            // Notification::factory(rand(3, 7))->create(['user_id' => $user->id]);
            WalletTransaction::factory(rand(2, 5))->create(['wallet_id' => $user->wallet->id]);

            
            $designs = Design::factory(rand(2, 5))->create([
                'user_id' => $user->id,
                'measurement_id' => $measurement->id,
            ]);

            
            foreach ($designs as $design) {
                DesignOptionSelection::factory()->create([
                    'design_id' => $design->id,
                    'design_option_id' => $collarType->id,
                ]);
                DesignOptionSelection::factory()->create([
                    'design_id' => $design->id,
                    'design_option_id' => $sleeveType->id,
                ]);
            }

            
            $orders = Order::factory(rand(1, 4))->create([
                'user_id' => $user->id,
                'address_id' => $user->addresses->random()->id,
            ]);

            
            foreach ($orders as $order) {
                
                $designsForOrder = $designs->random(rand(1, 2));
                $orderTotal = 0;

                foreach ($designsForOrder as $design) {
                    $quantity = rand(1, 2);
                    $subtotal = $design->unit_price * $quantity;
                    $orderTotal += $subtotal;

                    $order->designs()->attach($design->id, [
                        'quantity' => $quantity,
                        'unit_price' => $design->unit_price,
                        'subtotal' => $subtotal,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                
                $order->update(['total' => $orderTotal]);

           
                Invoice::factory()->create(['order_id' => $order->id, 'total' => $orderTotal]);
                
    
                Review::factory()->create([
                    'user_id' => $user->id, 
                    'order_id' => $order->id,
                    'status' => 'approved',
                ]);
            }
        }
    }
}




