<?php

class EventTest extends WP_UnitTestCase {

    public function test_event_creation() {
        $id = wp_insert_post([
            'post_type' => 'event',
            'post_title' => 'Test Event'
        ]);

        $this->assertNotEmpty($id);
    }

}