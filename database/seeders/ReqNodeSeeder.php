<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReqNodeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('req_nodes')->delete();

        DB::table('req_nodes')->insert([
           // swiss yacht regs
                [
                    "id" => 1,
                    "req_group_id" => 2,
                    "parent_id" => null,
                    "node" => "Titel",
                    "sort_order" => 0,
                    "can_link" => 0
                ],
                [
                    "id" => 2,
                    "req_group_id" => 2,
                    "parent_id" => 1,
                    "node" => "",
                    "sort_order" => 1,
                    "can_link" => 0
                ],
                [
                    "id" => 3,
                    "req_group_id" => 2,
                    "parent_id" => 2,
                    "node" => "1",
                    "sort_order" => 2,
                    "can_link" => 0
                ],
                [
                    "id" => 4,
                    "req_group_id" => 2,
                    "parent_id" => 3,
                    "node" => "1.1",
                    "sort_order" => 3,
                    "can_link" => 0
                ],
                [
                    "id" => 5,
                    "req_group_id" => 2,
                    "parent_id" => 3,
                    "node" => "1.2",
                    "sort_order" => 4,
                    "can_link" => 0
                ],
                [
                    "id" => 6,
                    "req_group_id" => 2,
                    "parent_id" => 3,
                    "node" => "1.3",
                    "sort_order" => 5,
                    "can_link" => 0
                ],
                [
                    "id" => 7,
                    "req_group_id" => 2,
                    "parent_id" => 1,
                    "node" => "2",
                    "sort_order" => 6,
                    "can_link" => 0
                ],
                [
                    "id" => 8,
                    "req_group_id" => 2,
                    "parent_id" => 7,
                    "node" => "2",
                    "sort_order" => 7,
                    "can_link" => 0
                ],
                [
                    "id" => 9,
                    "req_group_id" => 2,
                    "parent_id" => 8,
                    "node" => "2.1",
                    "sort_order" => 8,
                    "can_link" => 0
                ],
                [
                    "id" => 10,
                    "req_group_id" => 2,
                    "parent_id" => 8,
                    "node" => "2.2",
                    "sort_order" => 9,
                    "can_link" => 0
                ],
                [
                    "id" => 11,
                    "req_group_id" => 2,
                    "parent_id" => 8,
                    "node" => "2.3",
                    "sort_order" => 10,
                    "can_link" => 0
                ],
                [
                    "id" => 12,
                    "req_group_id" => 2,
                    "parent_id" => 7,
                    "node" => "3",
                    "sort_order" => 11,
                    "can_link" => 0
                ],
                [
                    "id" => 13,
                    "req_group_id" => 2,
                    "parent_id" => 12,
                    "node" => "3.1",
                    "sort_order" => 12,
                    "can_link" => 0
                ],
                [
                    "id" => 14,
                    "req_group_id" => 2,
                    "parent_id" => 12,
                    "node" => "3.2",
                    "sort_order" => 13,
                    "can_link" => 0
                ],
                [
                    "id" => 15,
                    "req_group_id" => 2,
                    "parent_id" => 14,
                    "node" => "a",
                    "sort_order" => 14,
                    "can_link" => 0
                ],
                [
                    "id" => 16,
                    "req_group_id" => 2,
                    "parent_id" => 15,
                    "node" => "1",
                    "sort_order" => 15,
                    "can_link" => 1
                ],
                [
                    "id" => 17,
                    "req_group_id" => 2,
                    "parent_id" => 15,
                    "node" => "2",
                    "sort_order" => 16,
                    "can_link" => 1
                ],
                [
                    "id" => 18,
                    "req_group_id" => 2,
                    "parent_id" => 15,
                    "node" => "3",
                    "sort_order" => 17,
                    "can_link" => 1
                ],
                [
                    "id" => 19,
                    "req_group_id" => 2,
                    "parent_id" => 15,
                    "node" => "4",
                    "sort_order" => 18,
                    "can_link" => 1
                ],
                [
                    "id" => 20,
                    "req_group_id" => 2,
                    "parent_id" => 14,
                    "node" => "b",
                    "sort_order" => 19,
                    "can_link" => 0
                ],
                [
                    "id" => 21,
                    "req_group_id" => 2,
                    "parent_id" => 20,
                    "node" => "1",
                    "sort_order" => 20,
                    "can_link" => 1
                ],
                [
                    "id" => 22,
                    "req_group_id" => 2,
                    "parent_id" => 14,
                    "node" => "c",
                    "sort_order" => 21,
                    "can_link" => 0
                ],
                [
                    "id" => 23,
                    "req_group_id" => 2,
                    "parent_id" => 22,
                    "node" => "1",
                    "sort_order" => 22,
                    "can_link" => 1
                ],
                [
                    "id" => 24,
                    "req_group_id" => 2,
                    "parent_id" => 22,
                    "node" => "1",
                    "sort_order" => 23,
                    "can_link" => 1
                ],
                [
                    "id" => 25,
                    "req_group_id" => 2,
                    "parent_id" => 22,
                    "node" => "1",
                    "sort_order" => 24,
                    "can_link" => 1
                ],
                [
                    "id" => 26,
                    "req_group_id" => 2,
                    "parent_id" => 14,
                    "node" => "d",
                    "sort_order" => 25,
                    "can_link" => 0
                ],
                [
                    "id" => 27,
                    "req_group_id" => 2,
                    "parent_id" => 26,
                    "node" => "1",
                    "sort_order" => 26,
                    "can_link" => 1
                ],
                [
                    "id" => 28,
                    "req_group_id" => 2,
                    "parent_id" => 26,
                    "node" => "1",
                    "sort_order" => 27,
                    "can_link" => 1
                ],
                [
                    "id" => 29,
                    "req_group_id" => 2,
                    "parent_id" => 26,
                    "node" => "1",
                    "sort_order" => 28,
                    "can_link" => 1
                ],
                [
                    "id" => 30,
                    "req_group_id" => 2,
                    "parent_id" => 26,
                    "node" => "1",
                    "sort_order" => 29,
                    "can_link" => 1
                ],
                [
                    "id" => 31,
                    "req_group_id" => 2,
                    "parent_id" => 26,
                    "node" => "1",
                    "sort_order" => 30,
                    "can_link" => 1
                ],
                [
                    "id" => 32,
                    "req_group_id" => 2,
                    "parent_id" => 14,
                    "node" => "e",
                    "sort_order" => 31,
                    "can_link" => 0
                ],
                [
                    "id" => 33,
                    "req_group_id" => 2,
                    "parent_id" => 32,
                    "node" => "1",
                    "sort_order" => 32,
                    "can_link" => 1
                ],
                [
                    "id" => 34,
                    "req_group_id" => 2,
                    "parent_id" => 32,
                    "node" => "1",
                    "sort_order" => 33,
                    "can_link" => 1
                ],
                [
                    "id" => 35,
                    "req_group_id" => 2,
                    "parent_id" => 14,
                    "node" => "f",
                    "sort_order" => 34,
                    "can_link" => 0
                ],
                [
                    "id" => 36,
                    "req_group_id" => 2,
                    "parent_id" => 35,
                    "node" => "1",
                    "sort_order" => 35,
                    "can_link" => 1
                ],
                [
                    "id" => 37,
                    "req_group_id" => 2,
                    "parent_id" => 35,
                    "node" => "1",
                    "sort_order" => 36,
                    "can_link" => 1
                ],
                [
                    "id" => 38,
                    "req_group_id" => 2,
                    "parent_id" => 35,
                    "node" => "1",
                    "sort_order" => 37,
                    "can_link" => 1
                ],
                [
                    "id" => 39,
                    "req_group_id" => 2,
                    "parent_id" => 35,
                    "node" => "1",
                    "sort_order" => 38,
                    "can_link" => 1
                ],
                [
                    "id" => 40,
                    "req_group_id" => 2,
                    "parent_id" => 35,
                    "node" => "1",
                    "sort_order" => 39,
                    "can_link" => 1
                ],
                [
                    "id" => 41,
                    "req_group_id" => 2,
                    "parent_id" => 14,
                    "node" => "g",
                    "sort_order" => 40,
                    "can_link" => 0
                ],
                [
                    "id" => 42,
                    "req_group_id" => 2,
                    "parent_id" => 41,
                    "node" => "1",
                    "sort_order" => 41,
                    "can_link" => 1
                ],
                [
                    "id" => 43,
                    "req_group_id" => 2,
                    "parent_id" => 12,
                    "node" => "3.3",
                    "sort_order" => 42,
                    "can_link" => 0
                ],
                [
                    "id" => 44,
                    "req_group_id" => 2,
                    "parent_id" => 43,
                    "node" => "1",
                    "sort_order" => 43,
                    "can_link" => 1
                ],
                [
                    "id" => 45,
                    "req_group_id" => 2,
                    "parent_id" => 7,
                    "node" => "4",
                    "sort_order" => 44,
                    "can_link" => 0
                ],
                [
                    "id" => 46,
                    "req_group_id" => 2,
                    "parent_id" => 45,
                    "node" => "4.1",
                    "sort_order" => 45,
                    "can_link" => 0
                ],
                [
                    "id" => 47,
                    "req_group_id" => 2,
                    "parent_id" => 45,
                    "node" => "4.2",
                    "sort_order" => 46,
                    "can_link" => 0
                ],
                [
                    "id" => 48,
                    "req_group_id" => 2,
                    "parent_id" => 1,
                    "node" => "2",
                    "sort_order" => 47,
                    "can_link" => 0
                ],
                [
                    "id" => 49,
                    "req_group_id" => 2,
                    "parent_id" => 48,
                    "node" => "5",
                    "sort_order" => 48,
                    "can_link" => 0
                ],
                [
                    "id" => 50,
                    "req_group_id" => 2,
                    "parent_id" => 49,
                    "node" => "5.1",
                    "sort_order" => 49,
                    "can_link" => 0
                ],
                [
                    "id" => 51,
                    "req_group_id" => 2,
                    "parent_id" => 50,
                    "node" => "a",
                    "sort_order" => 50,
                    "can_link" => 0
                ],
                [
                    "id" => 52,
                    "req_group_id" => 2,
                    "parent_id" => 50,
                    "node" => "b",
                    "sort_order" => 51,
                    "can_link" => 0
                ],
                [
                    "id" => 53,
                    "req_group_id" => 2,
                    "parent_id" => 50,
                    "node" => "c",
                    "sort_order" => 52,
                    "can_link" => 0
                ],
                [
                    "id" => 54,
                    "req_group_id" => 2,
                    "parent_id" => 48,
                    "node" => "6",
                    "sort_order" => 53,
                    "can_link" => 0
                ],
                [
                    "id" => 55,
                    "req_group_id" => 2,
                    "parent_id" => 54,
                    "node" => "6.1",
                    "sort_order" => 54,
                    "can_link" => 0
                ],
                [
                    "id" => 56,
                    "req_group_id" => 2,
                    "parent_id" => 54,
                    "node" => "6.2",
                    "sort_order" => 55,
                    "can_link" => 0
                ],
                [
                    "id" => 57,
                    "req_group_id" => 2,
                    "parent_id" => 54,
                    "node" => "6.3",
                    "sort_order" => 56,
                    "can_link" => 0
                ],
                [
                    "id" => 58,
                    "req_group_id" => 2,
                    "parent_id" => 48,
                    "node" => "7",
                    "sort_order" => 57,
                    "can_link" => 0
                ],
                [
                    "id" => 59,
                    "req_group_id" => 2,
                    "parent_id" => 58,
                    "node" => "7.1",
                    "sort_order" => 58,
                    "can_link" => 0
                ],
                [
                    "id" => 60,
                    "req_group_id" => 2,
                    "parent_id" => 58,
                    "node" => "7.2",
                    "sort_order" => 59,
                    "can_link" => 0
                ],
                [
                    "id" => 61,
                    "req_group_id" => 2,
                    "parent_id" => 48,
                    "node" => "8",
                    "sort_order" => 60,
                    "can_link" => 0
                ],
                [
                    "id" => 62,
                    "req_group_id" => 2,
                    "parent_id" => 61,
                    "node" => "8.1",
                    "sort_order" => 61,
                    "can_link" => 0
                ],
                [
                    "id" => 63,
                    "req_group_id" => 2,
                    "parent_id" => 61,
                    "node" => "8.1 bis",
                    "sort_order" => 62,
                    "can_link" => 0
                ],
                [
                    "id" => 64,
                    "req_group_id" => 2,
                    "parent_id" => 63,
                    "node" => "a",
                    "sort_order" => 63,
                    "can_link" => 0
                ],
                [
                    "id" => 65,
                    "req_group_id" => 2,
                    "parent_id" => 63,
                    "node" => "b",
                    "sort_order" => 64,
                    "can_link" => 0
                ],
                [
                    "id" => 66,
                    "req_group_id" => 2,
                    "parent_id" => 61,
                    "node" => "8.2",
                    "sort_order" => 65,
                    "can_link" => 0
                ],
                [
                    "id" => 67,
                    "req_group_id" => 2,
                    "parent_id" => 61,
                    "node" => "8.3",
                    "sort_order" => 66,
                    "can_link" => 0
                ],
                [
                    "id" => 68,
                    "req_group_id" => 2,
                    "parent_id" => 67,
                    "node" => "8.3 a.",
                    "sort_order" => 67,
                    "can_link" => 0
                ],
                [
                    "id" => 69,
                    "req_group_id" => 2,
                    "parent_id" => 67,
                    "node" => "8.3 b.",
                    "sort_order" => 68,
                    "can_link" => 0
                ],
                [
                    "id" => 70,
                    "req_group_id" => 2,
                    "parent_id" => 61,
                    "node" => "8.4",
                    "sort_order" => 69,
                    "can_link" => 0
                ],
                [
                    "id" => 71,
                    "req_group_id" => 2,
                    "parent_id" => 70,
                    "node" => "8.4 a.",
                    "sort_order" => 70,
                    "can_link" => 0
                ],
                [
                    "id" => 72,
                    "req_group_id" => 2,
                    "parent_id" => 70,
                    "node" => "8.4 b.",
                    "sort_order" => 71,
                    "can_link" => 0
                ],
                [
                    "id" => 73,
                    "req_group_id" => 2,
                    "parent_id" => 48,
                    "node" => "9",
                    "sort_order" => 72,
                    "can_link" => 0
                ],
                [
                    "id" => 74,
                    "req_group_id" => 2,
                    "parent_id" => 73,
                    "node" => "9.1",
                    "sort_order" => 73,
                    "can_link" => 0
                ],
                [
                    "id" => 75,
                    "req_group_id" => 2,
                    "parent_id" => 73,
                    "node" => "9.2",
                    "sort_order" => 74,
                    "can_link" => 0
                ],
                [
                    "id" => 76,
                    "req_group_id" => 2,
                    "parent_id" => 73,
                    "node" => "9.3",
                    "sort_order" => 75,
                    "can_link" => 0
                ],
                [
                    "id" => 77,
                    "req_group_id" => 2,
                    "parent_id" => 48,
                    "node" => "10",
                    "sort_order" => 76,
                    "can_link" => 0
                ],
                [
                    "id" => 78,
                    "req_group_id" => 2,
                    "parent_id" => 77,
                    "node" => "10.1",
                    "sort_order" => 77,
                    "can_link" => 0
                ],
                [
                    "id" => 79,
                    "req_group_id" => 2,
                    "parent_id" => 77,
                    "node" => "10.2",
                    "sort_order" => 78,
                    "can_link" => 0
                ],
                [
                    "id" => 80,
                    "req_group_id" => 2,
                    "parent_id" => 77,
                    "node" => "10.3",
                    "sort_order" => 79,
                    "can_link" => 0
                ],
                [
                    "id" => 81,
                    "req_group_id" => 2,
                    "parent_id" => 80,
                    "node" => "10.3 a.",
                    "sort_order" => 80,
                    "can_link" => 1
                ],
                [
                    "id" => 82,
                    "req_group_id" => 2,
                    "parent_id" => 80,
                    "node" => "10.3 b.",
                    "sort_order" => 81,
                    "can_link" => 1
                ],
                [
                    "id" => 83,
                    "req_group_id" => 2,
                    "parent_id" => 80,
                    "node" => "10.3 c.",
                    "sort_order" => 82,
                    "can_link" => 1
                ],
                [
                    "id" => 84,
                    "req_group_id" => 2,
                    "parent_id" => 80,
                    "node" => "10.3 d.",
                    "sort_order" => 83,
                    "can_link" => 1
                ],
                [
                    "id" => 85,
                    "req_group_id" => 2,
                    "parent_id" => 80,
                    "node" => "10.3 e.",
                    "sort_order" => 84,
                    "can_link" => 1
                ],
                [
                    "id" => 86,
                    "req_group_id" => 2,
                    "parent_id" => 80,
                    "node" => "10.3 f.",
                    "sort_order" => 85,
                    "can_link" => 1
                ],
                [
                    "id" => 87,
                    "req_group_id" => 2,
                    "parent_id" => 80,
                    "node" => "10.3 g.",
                    "sort_order" => 86,
                    "can_link" => 1
                ],
                [
                    "id" => 88,
                    "req_group_id" => 2,
                    "parent_id" => 80,
                    "node" => "10.3 h.",
                    "sort_order" => 87,
                    "can_link" => 1
                ],
                [
                    "id" => 89,
                    "req_group_id" => 2,
                    "parent_id" => 1,
                    "node" => "",
                    "sort_order" => 88,
                    "can_link" => 0
                ],
                [
                    "id" => 90,
                    "req_group_id" => 2,
                    "parent_id" => 89,
                    "node" => "11",
                    "sort_order" => 89,
                    "can_link" => 0
                ],
                [
                    "id" => 91,
                    "req_group_id" => 2,
                    "parent_id" => 90,
                    "node" => "11.1",
                    "sort_order" => 90,
                    "can_link" => 0
                ],
                [
                    "id" => 92,
                    "req_group_id" => 2,
                    "parent_id" => 90,
                    "node" => "11.2",
                    "sort_order" => 91,
                    "can_link" => 0
                ],
                [
                    "id" => 93,
                    "req_group_id" => 2,
                    "parent_id" => 90,
                    "node" => "11.3",
                    "sort_order" => 92,
                    "can_link" => 0
                ],
                [
                    "id" => 94,
                    "req_group_id" => 2,
                    "parent_id" => 89,
                    "node" => "12",
                    "sort_order" => 93,
                    "can_link" => 0
                ],
                [
                    "id" => 95,
                    "req_group_id" => 2,
                    "parent_id" => 94,
                    "node" => "12.1",
                    "sort_order" => 94,
                    "can_link" => 0
                ],
                [
                    "id" => 96,
                    "req_group_id" => 2,
                    "parent_id" => 94,
                    "node" => "12.2",
                    "sort_order" => 95,
                    "can_link" => 0
                ],
                [
                    "id" => 97,
                    "req_group_id" => 2,
                    "parent_id" => 94,
                    "node" => "12.3",
                    "sort_order" => 96,
                    "can_link" => 0
                ],
                [
                    "id" => 98,
                    "req_group_id" => 2,
                    "parent_id" => 1,
                    "node" => "",
                    "sort_order" => 97,
                    "can_link" => 0
                ],
                [
                    "id" => 99,
                    "req_group_id" => 2,
                    "parent_id" => 98,
                    "node" => "12a",
                    "sort_order" => 98,
                    "can_link" => 0
                ],
                [
                    "id" => 100,
                    "req_group_id" => 2,
                    "parent_id" => 99,
                    "node" => "12a 1",
                    "sort_order" => 99,
                    "can_link" => 0
                ],
                [
                    "id" => 101,
                    "req_group_id" => 2,
                    "parent_id" => 99,
                    "node" => "12a 2",
                    "sort_order" => 100,
                    "can_link" => 0
                ],
                [
                    "id" => 102,
                    "req_group_id" => 2,
                    "parent_id" => 101,
                    "node" => "12a 2 a.",
                    "sort_order" => 101,
                    "can_link" => 1
                ],
                [
                    "id" => 103,
                    "req_group_id" => 2,
                    "parent_id" => 101,
                    "node" => "12a 2 b.",
                    "sort_order" => 102,
                    "can_link" => 1
                ],
                [
                    "id" => 104,
                    "req_group_id" => 2,
                    "parent_id" => 101,
                    "node" => "12a 2 c.",
                    "sort_order" => 103,
                    "can_link" => 1
                ],
                [
                    "id" => 105,
                    "req_group_id" => 2,
                    "parent_id" => 104,
                    "node" => "12a 2 c. 1",
                    "sort_order" => 104,
                    "can_link" => 1
                ],
                [
                    "id" => 106,
                    "req_group_id" => 2,
                    "parent_id" => 104,
                    "node" => "12a 2 c. 2",
                    "sort_order" => 105,
                    "can_link" => 1
                ],
                [
                    "id" => 107,
                    "req_group_id" => 2,
                    "parent_id" => 104,
                    "node" => "12a 2 c. 3",
                    "sort_order" => 106,
                    "can_link" => 1
                ],
                [
                    "id" => 108,
                    "req_group_id" => 2,
                    "parent_id" => 1,
                    "node" => "",
                    "sort_order" => 107,
                    "can_link" => 0
                ],
                [
                    "id" => 109,
                    "req_group_id" => 2,
                    "parent_id" => 108,
                    "node" => "13",
                    "sort_order" => 108,
                    "can_link" => 0
                ],
                [
                    "id" => 110,
                    "req_group_id" => 2,
                    "parent_id" => 109,
                    "node" => "13.1",
                    "sort_order" => 109,
                    "can_link" => 0
                ],
                [
                    "id" => 111,
                    "req_group_id" => 2,
                    "parent_id" => 109,
                    "node" => "13.2",
                    "sort_order" => 110,
                    "can_link" => 0
                ],
                [
                    "id" => 112,
                    "req_group_id" => 2,
                    "parent_id" => 111,
                    "node" => "13.2 a.",
                    "sort_order" => 111,
                    "can_link" => 1
                ],
                [
                    "id" => 113,
                    "req_group_id" => 2,
                    "parent_id" => 111,
                    "node" => "13.2 b.",
                    "sort_order" => 112,
                    "can_link" => 1
                ],
                [
                    "id" => 114,
                    "req_group_id" => 2,
                    "parent_id" => 111,
                    "node" => "13.2 c.",
                    "sort_order" => 113,
                    "can_link" => 1
                ],
                [
                    "id" => 115,
                    "req_group_id" => 2,
                    "parent_id" => 109,
                    "node" => "13.2",
                    "sort_order" => 114,
                    "can_link" => 0
                ],
                [
                    "id" => 116,
                    "req_group_id" => 2,
                    "parent_id" => 115,
                    "node" => "13.3 a.",
                    "sort_order" => 115,
                    "can_link" => 1
                ],
                [
                    "id" => 117,
                    "req_group_id" => 2,
                    "parent_id" => 115,
                    "node" => "13.3 b.",
                    "sort_order" => 116,
                    "can_link" => 1
                ],
                [
                    "id" => 118,
                    "req_group_id" => 2,
                    "parent_id" => 108,
                    "node" => "14",
                    "sort_order" => 117,
                    "can_link" => 0
                ],
                [
                    "id" => 119,
                    "req_group_id" => 2,
                    "parent_id" => 118,
                    "node" => "",
                    "sort_order" => 118,
                    "can_link" => 0
                ],
                [
                    "id" => 120,
                    "req_group_id" => 2,
                    "parent_id" => 1,
                    "node" => "",
                    "sort_order" => 119,
                    "can_link" => 0
                ],
                [
                    "id" => 121,
                    "req_group_id" => 2,
                    "parent_id" => 1,
                    "node" => "",
                    "sort_order" => 120,
                    "can_link" => 0
                ],
                [
                    "id" => 122,
                    "req_group_id" => 2,
                    "parent_id" => 121,
                    "node" => "15",
                    "sort_order" => 121,
                    "can_link" => 0
                ],
                [
                    "id" => 123,
                    "req_group_id" => 2,
                    "parent_id" => 122,
                    "node" => "15.1",
                    "sort_order" => 122,
                    "can_link" => 0
                ],
                [
                    "id" => 124,
                    "req_group_id" => 2,
                    "parent_id" => 122,
                    "node" => "15.2",
                    "sort_order" => 123,
                    "can_link" => 0
                ],
                [
                    "id" => 125,
                    "req_group_id" => 2,
                    "parent_id" => 121,
                    "node" => "16",
                    "sort_order" => 124,
                    "can_link" => 0
                ],
                [
                    "id" => 126,
                    "req_group_id" => 2,
                    "parent_id" => 125,
                    "node" => "16.1",
                    "sort_order" => 125,
                    "can_link" => 0
                ],
                [
                    "id" => 127,
                    "req_group_id" => 2,
                    "parent_id" => 125,
                    "node" => "16.2",
                    "sort_order" => 126,
                    "can_link" => 0
                ],
                [
                    "id" => 128,
                    "req_group_id" => 2,
                    "parent_id" => 125,
                    "node" => "16.3",
                    "sort_order" => 127,
                    "can_link" => 0
                ],
                [
                    "id" => 129,
                    "req_group_id" => 2,
                    "parent_id" => 125,
                    "node" => "16.4",
                    "sort_order" => 128,
                    "can_link" => 0
                ],
                [
                    "id" => 130,
                    "req_group_id" => 2,
                    "parent_id" => 121,
                    "node" => "17",
                    "sort_order" => 129,
                    "can_link" => 0
                ],
                [
                    "id" => 131,
                    "req_group_id" => 2,
                    "parent_id" => 130,
                    "node" => "",
                    "sort_order" => 130,
                    "can_link" => 0
                ],
                [
                    "id" => 132,
                    "req_group_id" => 2,
                    "parent_id" => 121,
                    "node" => "18",
                    "sort_order" => 131,
                    "can_link" => 0
                ],
                [
                    "id" => 133,
                    "req_group_id" => 2,
                    "parent_id" => 132,
                    "node" => "18.1",
                    "sort_order" => 132,
                    "can_link" => 0
                ],
                [
                    "id" => 134,
                    "req_group_id" => 2,
                    "parent_id" => 132,
                    "node" => "18.2",
                    "sort_order" => 133,
                    "can_link" => 0
                ],
                [
                    "id" => 135,
                    "req_group_id" => 2,
                    "parent_id" => 1,
                    "node" => "",
                    "sort_order" => 134,
                    "can_link" => 0
                ],
                [
                    "id" => 136,
                    "req_group_id" => 2,
                    "parent_id" => 1,
                    "node" => "19",
                    "sort_order" => 135,
                    "can_link" => 0
                ],
                [
                    "id" => 137,
                    "req_group_id" => 2,
                    "parent_id" => 136,
                    "node" => "19.1",
                    "sort_order" => 135,
                    "can_link" => 0
                ],
                [
                    "id" => 138,
                    "req_group_id" => 2,
                    "parent_id" => 136,
                    "node" => "19.2",
                    "sort_order" => 136,
                    "can_link" => 0
                ],
                [
                    "id" => 139,
                    "req_group_id" => 2,
                    "parent_id" => 137,
                    "node" => "1",
                    "sort_order" => 137,
                    "can_link" => 1
                ],
                [
                    "id" => 140,
                    "req_group_id" => 2,
                    "parent_id" => 136,
                    "node" => "19.3",
                    "sort_order" => 136,
                    "can_link" => 0
                ],
                [
                    "id" => 141,
                    "req_group_id" => 2,
                    "parent_id" => 136,
                    "node" => "19.4",
                    "sort_order" => 137,
                    "can_link" => 0
                ],
                [
                    "id" => 142,
                    "req_group_id" => 2,
                    "parent_id" => 1,
                    "node" => "",
                    "sort_order" => 138,
                    "can_link" => 0
                ],
                [
                    "id" => 143,
                    "req_group_id" => 2,
                    "parent_id" => 141,
                    "node" => "20",
                    "sort_order" => 139,
                    "can_link" => 0
                ],
                [
                    "id" => 144,
                    "req_group_id" => 2,
                    "parent_id" => 142,
                    "node" => "20.1",
                    "sort_order" => 138,
                    "can_link" => 0
                ],
                [
                    "id" => 145,
                    "req_group_id" => 2,
                    "parent_id" => 142,
                    "node" => "20.2",
                    "sort_order" => 139,
                    "can_link" => 0
                ],
                [
                    "id" => 146,
                    "req_group_id" => 2,
                    "parent_id" => 1,
                    "node" => "",
                    "sort_order" => 140,
                    "can_link" => 0
                ],
                [
                    "id" => 147,
                    "req_group_id" => 2,
                    "parent_id" => 146,
                    "node" => "21",
                    "sort_order" => 141,
                    "can_link" => 0
                ],
                [
                    "id" => 148,
                    "req_group_id" => 2,
                    "parent_id" => 147,
                    "node" => "21.1",
                    "sort_order" => 140,
                    "can_link" => 0
                ],
                [
                    "id" => 149,
                    "req_group_id" => 2,
                    "parent_id" => 147,
                    "node" => "21.2",
                    "sort_order" => 141,
                    "can_link" => 0
                ],
                [
                    "id" => 150,
                    "req_group_id" => 2,
                    "parent_id" => 146,
                    "node" => "22",
                    "sort_order" => 142,
                    "can_link" => 0
                ],
                [
                    "id" => 151,
                    "req_group_id" => 2,
                    "parent_id" => 146,
                    "node" => "23",
                    "sort_order" => 143,
                    "can_link" => 0
                ],
                [
                    "id" => 152,
                    "req_group_id" => 2,
                    "parent_id" => 1,
                    "node" => "",
                    "sort_order" => 144,
                    "can_link" => 0
                ],
                [
                    "id" => 153,
                    "req_group_id" => 2,
                    "parent_id" => 151,
                    "node" => "24",
                    "sort_order" => 145,
                    "can_link" => 0
                ],
                [
                    "id" => 154,
                    "req_group_id" => 2,
                    "parent_id" => 152,
                    "node" => "24.1",
                    "sort_order" => 144,
                    "can_link" => 0
                ],
                [
                    "id" => 155,
                    "req_group_id" => 2,
                    "parent_id" => 152,
                    "node" => "24.2",
                    "sort_order" => 145,
                    "can_link" => 0
                ],

            ]);
    }
}
