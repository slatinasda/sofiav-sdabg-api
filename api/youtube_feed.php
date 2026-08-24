<?php

// https://stackoverflow.com/a/42189064

function json_feed($feed) {
  header('Access-Control-Allow-Origin: *');
  header('Access-Control-Allow-Methods: GET');
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($feed);
}

// RSS feed has no channel avatar, so it's pinned here
const CHANNEL_AVATAR = 'https://yt3.googleusercontent.com/ujTpn4mA5nxmE2RSrnq7SOUmwvhdSA8MsfRxu3InCX684-V-Dz3057yjssgYYC8fiUOFMUJ8=s80-c-k-c0x00ffffff-no-rj';

$youtube_feed_string = file_get_contents('https://www.youtube.com/feeds/videos.xml?channel_id=UCJGsHxYVN2cwmA9ds13vmyw');
$youtube_feed_xml = simplexml_load_string($youtube_feed_string);

$channel_title = (string)$youtube_feed_xml->author->name;
$channel_link = (string)$youtube_feed_xml->author->uri;

$latest_feeds = [];
foreach($youtube_feed_xml->entry as $item) {
  $title = (string)$item->title;
  if (strpos(mb_strtolower($title), 'на живо') !== false) {
    // Skip live stream URLs
    continue;
  }

  $link = (string)$item->link->attributes()->href;
  if (strpos($link, '/shorts/') !== false) {
    // Skip channel Shorts
    continue;
  }

  $media_group = $item->children('media', true);
  $thumbnail = (string)$media_group->group->thumbnail->attributes()->url;
  $description = (string)$media_group->group->description;

  $yt_group = $item->children('yt', true);
  $video_id = (string)$yt_group->videoId;

  $latest_feeds[] = [
    'title' => $title,
    'link' => $link,
    'videoId' => $video_id,
    'thumbnail' => $thumbnail,
    'description' => $description,
    'published' => (string)$item->published,
    'channelTitle' => $channel_title,
    'channelLink' => $channel_link,
    'channelAvatar' => CHANNEL_AVATAR,
  ];
}


json_feed($latest_feeds);
