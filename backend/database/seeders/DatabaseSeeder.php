<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Deposit;
use App\Models\Notification;
use App\Models\RentalRequest;
use App\Models\Review;
use App\Models\Room;
use App\Models\RoomImage;
use App\Models\User;
use App\Models\ViewingAppointment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        $admin = User::create([
            'name' => 'Khang An',
            'email' => 'admin@khangan.com',
            'password' => Hash::make('password123'),
            'phone' => '0901234567',
            'address' => 'Tuy Hòa, Phú Yên',
            'role' => 'admin',
            'status' => 'active',
        ]);

        $landlord1 = User::create([
            'name' => 'Nguyễn Văn Minh',
            'email' => 'vanminh@gmail.com',
            'password' => Hash::make('password123'),
            'phone' => '0912345678',
            'address' => 'Phường 7, Tuy Hòa, Phú Yên',
            'role' => 'landlord',
            'status' => 'active',
        ]);

        $landlord2 = User::create([
            'name' => 'Trần Thị Hồng',
            'email' => 'thihong@gmail.com',
            'password' => Hash::make('password123'),
            'phone' => '0923456789',
            'address' => 'Phường 5, Tuy Hòa, Phú Yên',
            'role' => 'landlord',
            'status' => 'active',
        ]);

        $tenant1 = User::create([
            'name' => 'Nguyễn Minh Anh',
            'email' => 'minhanh@gmail.com',
            'password' => Hash::make('password123'),
            'phone' => '0934567890',
            'address' => 'Tuy Hòa, Phú Yên',
            'role' => 'tenant',
            'status' => 'active',
        ]);

        $tenant2 = User::create([
            'name' => 'Lê Hoàng Nam',
            'email' => 'hoangnam@gmail.com',
            'password' => Hash::make('password123'),
            'phone' => '0945678901',
            'address' => 'Tuy Hòa, Phú Yên',
            'role' => 'tenant',
            'status' => 'active',
        ]);

        $tenant3 = User::create([
            'name' => 'Phạm Thu Hà',
            'email' => 'thuha@gmail.com',
            'password' => Hash::make('password123'),
            'phone' => '0956789012',
            'address' => 'Tuy Hòa, Phú Yên',
            'role' => 'tenant',
            'status' => 'locked',
        ]);

        // 2. Seed Amenities
        $amenitiesData = [
            ['name' => 'Wi-Fi', 'description' => 'Có kết nối Internet không dây trong phòng.'],
            ['name' => 'Máy lạnh', 'description' => 'Phòng được trang bị máy điều hòa nhiệt độ.'],
            ['name' => 'Chỗ để xe', 'description' => 'Có khu vực gửi xe dành cho người thuê.'],
            ['name' => 'Tủ lạnh', 'description' => 'Phòng được trang bị tủ lạnh riêng.'],
            ['name' => 'Máy giặt', 'description' => 'Có máy giặt sử dụng riêng hoặc chung.'],
            ['name' => 'Nhà bếp', 'description' => 'Có khu vực nấu ăn trong phòng.'],
            ['name' => 'Tivi', 'description' => 'Phòng được trang bị tivi.'],
            ['name' => 'Nhà vệ sinh riêng', 'description' => 'Phòng có nhà vệ sinh khép kín.'],
            ['name' => 'Camera an ninh', 'description' => 'Có hệ thống camera giám sát khu vực chung.'],
        ];

        $amenityModels = [];
        foreach ($amenitiesData as $item) {
            $amenityModels[] = Amenity::create([
                'name' => $item['name'],
                'description' => $item['description'],
                'created_at' => now(),
            ]);
        }

        // 3. Seed Rooms
        $room1 = Room::create([
            'landlord_id' => $landlord1->id,
            'title' => 'Phòng trọ cao cấp gần Đại học',
            'description' => 'Phòng sạch sẽ, thoáng mát, gần trường học và chợ, an ninh tốt.',
            'price' => 2500000,
            'area' => 25.0,
            'address' => 'Đường Nguyễn Huệ, Phường 7, Tuy Hòa',
            'province' => 'Phú Yên',
            'district' => 'Thành phố Tuy Hòa',
            'ward' => 'Phường 7',
            'max_people' => 2,
            'status' => 'available',
            'approval_status' => 'approved',
        ]);

        $room2 = Room::create([
            'landlord_id' => $landlord2->id,
            'title' => 'Phòng trọ đầy đủ nội thất',
            'description' => 'Có giường, tủ, máy lạnh và nhà vệ sinh riêng, ban công thoáng.',
            'price' => 3200000,
            'area' => 30.0,
            'address' => 'Đường Lê Duẩn, Phường 6, Tuy Hòa',
            'province' => 'Phú Yên',
            'district' => 'Thành phố Tuy Hòa',
            'ward' => 'Phường 6',
            'max_people' => 3,
            'status' => 'available',
            'approval_status' => 'approved',
        ]);

        $room3 = Room::create([
            'landlord_id' => $landlord1->id,
            'title' => 'Phòng trọ giá rẻ cho sinh viên',
            'description' => 'Phù hợp cho sinh viên, khu vực an ninh, giá điện nước bình dân.',
            'price' => 1500000,
            'area' => 18.0,
            'address' => 'Phường 7, Tuy Hòa',
            'province' => 'Phú Yên',
            'district' => 'Thành phố Tuy Hòa',
            'ward' => 'Phường 7',
            'max_people' => 2,
            'status' => 'available',
            'approval_status' => 'pending',
        ]);

        $room4 = Room::create([
            'landlord_id' => $landlord2->id,
            'title' => 'Phòng trọ có gác lửng hiện đại',
            'description' => 'Thiết kế mới xây, gác cao không đụng đầu, giờ giấc tự do.',
            'price' => 2200000,
            'area' => 22.0,
            'address' => 'Phường 9, Tuy Hòa',
            'province' => 'Phú Yên',
            'district' => 'Thành phố Tuy Hòa',
            'ward' => 'Phường 9',
            'max_people' => 2,
            'status' => 'held',
            'approval_status' => 'approved',
        ]);

        // 4. Seed Room Images
        RoomImage::create([
            'room_id' => $room1->id,
            'image_url' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800',
            'is_thumbnail' => true,
            'created_at' => now(),
        ]);
        RoomImage::create([
            'room_id' => $room2->id,
            'image_url' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=800',
            'is_thumbnail' => true,
            'created_at' => now(),
        ]);
        RoomImage::create([
            'room_id' => $room3->id,
            'image_url' => 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=800',
            'is_thumbnail' => true,
            'created_at' => now(),
        ]);
        RoomImage::create([
            'room_id' => $room4->id,
            'image_url' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800',
            'is_thumbnail' => true,
            'created_at' => now(),
        ]);

        // 5. Attach Amenities to Rooms
        $room1->amenities()->attach([$amenityModels[0]->id, $amenityModels[1]->id, $amenityModels[2]->id, $amenityModels[7]->id]);
        $room2->amenities()->attach([$amenityModels[0]->id, $amenityModels[1]->id, $amenityModels[3]->id, $amenityModels[4]->id, $amenityModels[7]->id]);
        $room3->amenities()->attach([$amenityModels[0]->id, $amenityModels[2]->id]);
        $room4->amenities()->attach([$amenityModels[0]->id, $amenityModels[1]->id, $amenityModels[7]->id]);

        // 6. Seed Viewing Appointments
        $appointment1 = ViewingAppointment::create([
            'room_id' => $room1->id,
            'tenant_id' => $tenant1->id,
            'appointment_date' => now()->addDays(2)->setTime(9, 30),
            'message' => 'Tôi muốn đến xem phòng và tìm hiểu thêm về chi phí điện nước.',
            'status' => 'confirmed',
            'landlord_note' => 'Chủ trọ đã đồng ý lịch hẹn vào sáng thứ 7.',
        ]);

        $appointment2 = ViewingAppointment::create([
            'room_id' => $room2->id,
            'tenant_id' => $tenant2->id,
            'appointment_date' => now()->addDays(3)->setTime(14, 0),
            'message' => 'Tôi muốn xem phòng vào cuối tuần.',
            'status' => 'pending',
            'landlord_note' => null,
        ]);

        // 7. Seed Rental Requests
        $rentalRequest1 = RentalRequest::create([
            'room_id' => $room4->id,
            'tenant_id' => $tenant1->id,
            'appointment_id' => $appointment1->id,
            'desired_move_in_date' => now()->addDays(7)->toDateString(),
            'message' => 'Tôi đã xem phòng và muốn làm thủ tục thuê lâu dài.',
            'status' => 'accepted',
        ]);

        // 8. Seed Deposits
        Deposit::create([
            'rental_request_id' => $rentalRequest1->id,
            'amount' => 1000000,
            'payment_method' => 'Chuyển khoản ngân hàng',
            'transaction_code' => 'TXN' . time() . '001',
            'status' => 'confirmed',
            'deposited_at' => now()->subDay(),
            'confirmed_at' => now(),
            'created_at' => now(),
        ]);

        // 9. Seed Reviews
        Review::create([
            'room_id' => $room1->id,
            'user_id' => $tenant1->id,
            'rental_request_id' => $rentalRequest1->id,
            'rating' => 5,
            'comment' => 'Phòng rất sạch sẽ, thoáng mát. Chủ trọ thân thiện và hỗ trợ nhiệt tình!',
        ]);

        // 10. Seed Notifications
        Notification::create([
            'user_id' => $admin->id,
            'title' => 'Chào mừng đến với KhangAn RentalRoom',
            'message' => 'Hệ thống quản trị đã kết nối thành công với cơ sở dữ liệu MySQL.',
            'type' => 'system',
            'is_read' => false,
            'created_at' => now(),
        ]);
        Notification::create([
            'user_id' => $landlord1->id,
            'title' => 'Tin đăng phòng được duyệt',
            'message' => 'Phòng trọ cao cấp gần Đại học của bạn đã được quản trị viên duyệt.',
            'type' => 'room',
            'is_read' => true,
            'created_at' => now(),
        ]);
    }
}
