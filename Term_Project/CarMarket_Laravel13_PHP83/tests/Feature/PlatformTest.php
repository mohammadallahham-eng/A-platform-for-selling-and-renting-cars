<?php
namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Car;
use App\Models\PurchaseRequest;
use App\Models\Review;
use App\Models\User;
use App\Support\Price;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlatformTest extends TestCase
{
    use RefreshDatabase;

    private function car(User $owner, array $extra = []): Car
    {
        return Car::create(array_merge([
            'user_id'=>$owner->id, 'title'=>'Toyota Camry 2024 excellent condition',
            'brand'=>'Toyota','model'=>'Camry','year'=>2024,'condition'=>'used',
            'listing_type'=>'rent','price'=>'20.500','currency'=>'ل.س','mileage'=>12000,
            'city'=>'دمشق','description'=>'An immaculate car, maintained regularly and ready to rent.',
            'transmission'=>'automatic','fuel'=>'petrol','status'=>'approved',
        ], $extra));
    }

    public function test_guest_only_sees_approved_cars(): void
    {
        $seller=User::factory()->create(['role'=>'advertiser']);
        $good=$this->car($seller);
        $bad=$this->car($seller,['title'=>'Pending secret car','status'=>'pending']);
        $this->get(route('cars.index'))->assertOk()->assertSee($good->title)->assertDontSee($bad->title);
        $this->get(route('cars.show',$bad))->assertNotFound();
    }

    public function test_registration_never_allows_admin(): void
    {
        $this->post(route('register.submit'),['name'=>'New user','email'=>'new@demo.test','password'=>'TestPassword123','password_confirmation'=>'TestPassword123','role'=>'admin'])
            ->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users',['email'=>'new@demo.test']);
    }

    public function test_only_advertiser_can_create_ad(): void
    {
        $customer=User::factory()->create(['role'=>'customer']);
        $this->actingAs($customer)->get(route('advertiser.cars.create'))->assertForbidden();
    }

    public function test_advertiser_cannot_modify_another_advertisers_car(): void
    {
        $owner=User::factory()->create(['role'=>'advertiser']);
        $other=User::factory()->create(['role'=>'advertiser']);
        $car=$this->car($owner);
        $this->actingAs($other)->patch(route('advertiser.cars.archive',$car))->assertForbidden();
        $this->assertDatabaseHas('cars',['id'=>$car->id,'status'=>'approved']);
    }

    public function test_rental_price_and_booking_pending_status(): void
    {
        $seller=User::factory()->create(['role'=>'advertiser']);$customer=User::factory()->create();$car=$this->car($seller);
        $from=now()->addDays(2)->format('Y-m-d');$to=now()->addDays(5)->format('Y-m-d');
        $this->actingAs($customer)->post(route('bookings.store',$car),['start_date'=>$from,'end_date'=>$to])->assertRedirect(route('bookings.index'));
        $this->assertDatabaseHas('bookings',['car_id'=>$car->id,'user_id'=>$customer->id,'total_price'=>61.5,'status'=>'pending']);
    }

    public function test_confirmed_bookings_cannot_overlap():void
    {
        $seller=User::factory()->create(['role'=>'advertiser']);$a=User::factory()->create();$b=User::factory()->create();$car=$this->car($seller);
        $from=now()->addDays(3)->format('Y-m-d');$to=now()->addDays(6)->format('Y-m-d');
        $first=Booking::create(['car_id'=>$car->id,'user_id'=>$a->id,'start_date'=>$from,'end_date'=>$to,'daily_rate'=>'20.500','total_price'=>'61.500','status'=>'pending']);
        $second=Booking::create(['car_id'=>$car->id,'user_id'=>$b->id,'start_date'=>$from,'end_date'=>$to,'daily_rate'=>'20.500','total_price'=>'61.500','status'=>'pending']);
        $this->actingAs($seller)->patch(route('advertiser.bookings.update',$first),['status'=>'confirmed'])->assertSessionHas('success');
        $this->actingAs($seller)->patch(route('advertiser.bookings.update',$second),['status'=>'confirmed'])->assertSessionHasErrors('status');
        $this->assertSame('confirmed',$first->fresh()->status);
        $this->assertSame('pending',$second->fresh()->status);
    }

    public function test_purchase_request_is_not_payment():void
    {
        $seller=User::factory()->create(['role'=>'advertiser']);$buyer=User::factory()->create();$car=$this->car($seller,['listing_type'=>'sale','price'=>'5800.000']);
        $this->actingAs($buyer)->post(route('purchases.store',$car),['message'=>'I would like to arrange a viewing.'])->assertRedirect(route('purchases.index'));
        $purchase=PurchaseRequest::firstOrFail();
        $this->actingAs($seller)->patch(route('advertiser.purchases.update',$purchase),['status'=>'accepted'])->assertSessionHas('success');
        $this->assertSame('accepted',$purchase->fresh()->status);
        $this->assertSame('approved',$car->fresh()->status); // Not automatically sold/paid.
    }

    public function test_only_verified_customer_can_review():void
    {
        $seller=User::factory()->create(['role'=>'advertiser']);$buyer=User::factory()->create();$car=$this->car($seller,['listing_type'=>'sale']);
        $data=['rating'=>5,'comment'=>'The car matched the description.'];
        $this->actingAs($buyer)->post(route('reviews.store',$car),$data)->assertForbidden();
        PurchaseRequest::create(['car_id'=>$car->id,'user_id'=>$buyer->id,'message'=>'Interested in the car.','status'=>'accepted']);
        $this->actingAs($buyer)->post(route('reviews.store',$car),$data)->assertSessionHas('success');
        $this->assertDatabaseHas('reviews',['car_id'=>$car->id,'user_id'=>$buyer->id,'rating'=>5]);
    }

    public function test_admin_can_approve_pending_ad():void
    {
        $admin=User::factory()->create(['role'=>'admin']);$seller=User::factory()->create(['role'=>'advertiser']);$car=$this->car($seller,['status'=>'pending']);
        $this->actingAs($admin)->patch(route('admin.cars.moderate',$car),['status'=>'approved'])->assertSessionHas('success');
        $this->assertSame('approved',$car->fresh()->status);
    }

    public function test_money_helper_handles_minor_units():void
    {
        $this->assertSame(20500,Price::toMinorUnits('20.5'));
        $this->assertSame('61.500',Price::formatMinorUnits(20500*3));
    }
}
