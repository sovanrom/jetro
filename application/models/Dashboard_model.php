<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends MY_Model {

	protected $table = 'invoice';

	public function __construct()
	{
		parent::__construct();
	}
//     function summary(){
// 	    $sql = "select 
//                     sum(room) as room,
//                     sum(staying) as staying,
//                     sum(tobeleave) as tobeleave,
//                     sum(tobecome) as tobecome 
                    
//                 from(
//                     select  
//                         case when r.id=s.room_id then 0 else count(r.id) end as room,
//                         case when s.type_id=2 then count(s.room_id) else 0 end as staying,
//                         case when s.type_id=3 then count(s.room_id) else 0 end as tobeleave,
//                         case when s.type_id=6 then count(s.room_id) else 0 end as tobecome 
                         
//                     from rooms r
//                     left join stayings s on s.room_id = r.id 
//                     left join types t on t.id = s.type_id 
                    
//                     and s.`status` = 1 
//                     and s.type_id!=4
                    
//                     group by t.name
//                 ) v ";
//         return $this->db->query($sql)->row();
//     }
}