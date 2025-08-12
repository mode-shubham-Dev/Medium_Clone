@props(['user', 'size' => 'w-16 h-16'])

@if($user->image)
    <img src="{{ $user->imageUrl() }}" alt="{{ $user->name }}" class="{{ $size }} rounded-full mt-4">
@else
    <img src="https://png.pngtree.com/png-vector/20190710/ourmid/pngtree-user-vector-avatar-png-image_1541962.jpg"
        alt="Dummy" class="{{ $size }} rounded-full">
@endif