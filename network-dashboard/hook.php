<?php
if ( !defined( 'ABSPATH' ) ) { exit; } // Exit if accessed directly.

add_action( 'dt_insert_report', function( $args ){

    if ( ! function_exists( 'dt_network_site_id' ) ) {
        return;
    }
    if ( ! class_exists( 'DT_Network_Dashboard_Metrics_Base' ) ) {
        return;
    }
    if ( ! isset( $args['type'], $args['subtype'], $args['post_id'] ) ) {
        return;
    }

    if ( 'share_app' === $args['type'] && 'ocf' === $args['subtype'] ) {
        $data = [
            'site_id' => dt_network_site_id(),
            'site_record_id' => null,
            'site_object_id' => $args['post_id'],
            'action' => $args['type'],
            'category' => $args['subtype'],
            // Rounded to about 1 km so partner dashboards don't get exact share locations.
            'lng' => isset( $args['lng'] ) && is_numeric( $args['lng'] ) ? round( (float) $args['lng'], 2 ) : '',
            'lat' => isset( $args['lat'] ) && is_numeric( $args['lat'] ) ? round( (float) $args['lat'], 2 ) : '',
            'level' => $args['level'] ?? '',
            'label' => $args['label'] ?? '',
            'grid_id' => $args['grid_id'] ?? '',
            'payload' => $args['payload'] ?? [ 'language_code' => get_locale() ],
            'timestamp' => $args['time_end'] ?? time()
        ];

        DT_Network_Activity_Log::insert( $data );
    }
}, 10, 1 );

/**
 * READ LOG
 */
add_filter( 'dt_network_dashboard_build_message', 'dt_share_app_list_build_message', 10, 1 );
function dt_share_app_list_build_message( $activity_log ){

    if ( ! function_exists( 'dt_create_initials' ) ) {
        foreach ( $activity_log as $index => $log ){

            /* prayer_list_app */
            if ( 'share_app' === $log['action'] ) {
                $initials = dt_create_initials( $log['lng'], $log['lat'], $log['payload'] );
                $activity_log[$index]['message'] = $initials . ' is sharing about Jesus.' . $log['label'] ?? '';
            }
        }
    }

    return $activity_log;
}
