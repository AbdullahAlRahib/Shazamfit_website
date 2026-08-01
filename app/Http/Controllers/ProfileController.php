<?php

namespace App\Http\Controllers;

use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('account.profile');
    }

    public function addresses()
    {
        $addresses = Auth::user()->addresses()->orderByDesc('is_default')->get();
        $districts = $this->getDistricts();
        return view('account.addresses', compact('addresses', 'districts'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('profiles', 'public');
            $user->image = $image;
        }

        $user->name  = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->save();

        return back()->with('success', 'Profile updated successfully!');
    }

    public function storeAddress(Request $request)
    {
        $request->validate([
            'type'            => 'required|in:home,office',
            'address_details' => 'required|string|max:500',
            'district'        => 'required|string|max:100',
        ]);

        $user = Auth::user();
        $isDefault = $user->addresses()->count() === 0;

        if ($request->boolean('is_default')) {
            $user->addresses()->update(['is_default' => false]);
            $isDefault = true;
        }

        UserAddress::create([
            'user_id'         => $user->id,
            'type'            => $request->type,
            'label'           => $request->label,
            'address_details' => $request->address_details,
            'district'        => $request->district,
            'is_default'      => $isDefault,
        ]);

        return back()->with('success', 'Address added successfully!');
    }

    public function destroyAddress(UserAddress $address)
    {
        if ($address->user_id !== Auth::id()) abort(403);
        $address->delete();
        return back()->with('success', 'Address removed.');
    }

    public function setDefaultAddress(UserAddress $address)
    {
        if ($address->user_id !== Auth::id()) abort(403);
        Auth::user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);
        return back()->with('success', 'Default address updated.');
    }

    private function getDistricts(): array
    {
        return [
            'Dhaka', 'Faridpur', 'Gazipur', 'Gopalganj', 'Kishoreganj',
            'Madaripur', 'Manikganj', 'Munshiganj', 'Narayanganj', 'Narsingdi',
            'Rajbari', 'Shariatpur', 'Tangail',
            'Mymensingh', 'Jamalpur', 'Netrokona', 'Sherpur',
            'Chittagong', 'Bandarban', 'Brahmanbaria', 'Chandpur', 'Comilla',
            "Cox's Bazar", 'Feni', 'Khagrachhari', 'Lakshmipur', 'Noakhali', 'Rangamati',
            'Sylhet', 'Habiganj', 'Moulvibazar', 'Sunamganj',
            'Rajshahi', 'Bogra', 'Chapainawabganj', 'Joypurhat', 'Naogaon',
            'Natore', 'Pabna', 'Sirajganj',
            'Rangpur', 'Dinajpur', 'Gaibandha', 'Kurigram', 'Lalmonirhat',
            'Nilphamari', 'Panchagarh', 'Thakurgaon',
            'Khulna', 'Bagerhat', 'Chuadanga', 'Jessore', 'Jhenaidah',
            'Kushtia', 'Magura', 'Meherpur', 'Narail', 'Satkhira',
            'Barisal', 'Barguna', 'Bhola', 'Jhalokati', 'Patuakhali', 'Pirojpur',
        ];
    }
}
