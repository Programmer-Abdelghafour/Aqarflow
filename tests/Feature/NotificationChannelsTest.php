<?php

use App\Models\Inquiry;
use App\Models\Property;
use App\Models\User;
use App\Notifications\Channels\SmsChannel;
use App\Notifications\NewInquiryReceived;
use App\Services\Sms\SmsSender;
use Illuminate\Contracts\Queue\ShouldQueue;

test('property notifications cover database, mail and sms channels', function () {
    $owner = User::factory()->owner()->create(['phone' => '+212600000000']);
    $inquiry = Inquiry::factory()->create(['property_id' => Property::factory()->for($owner)]);
    $notification = new NewInquiryReceived($inquiry->load('property'));

    expect($notification->via($owner))->toBe(['database', 'mail', SmsChannel::class])
        ->and($notification)->toBeInstanceOf(ShouldQueue::class)
        ->and($notification->toMail($owner)->subject)->toContain('New inquiry')
        ->and($notification->toSms($owner))->toStartWith('Aqarflow:')
        ->and($notification->toArray($owner))->toHaveKeys(['title', 'body', 'url', 'icon']);
});

test('the sms channel sends when enabled and a phone number exists', function () {
    config(['services.sms.enabled' => true]);

    $sender = Mockery::mock(SmsSender::class);
    $sender->shouldReceive('send')
        ->once()
        ->with('+212600000000', Mockery::on(fn (string $message) => str_starts_with($message, 'Aqarflow:')));

    $owner = User::factory()->owner()->create(['phone' => '+212600000000']);
    $inquiry = Inquiry::factory()->create(['property_id' => Property::factory()->for($owner)]);

    (new SmsChannel($sender))->send($owner, new NewInquiryReceived($inquiry->load('property')));
});

test('the sms channel is skipped when disabled or without a phone number', function () {
    $sender = Mockery::mock(SmsSender::class);
    $sender->shouldNotReceive('send');

    $channel = new SmsChannel($sender);

    $withPhone = User::factory()->owner()->create(['phone' => '+212600000000']);
    $withoutPhone = User::factory()->owner()->create(['phone' => null]);
    $inquiry = Inquiry::factory()->create(['property_id' => Property::factory()->for($withPhone)]);
    $notification = new NewInquiryReceived($inquiry->load('property'));

    config(['services.sms.enabled' => false]);
    $channel->send($withPhone, $notification);

    config(['services.sms.enabled' => true]);
    $channel->send($withoutPhone, $notification);

    expect(true)->toBeTrue();
});
