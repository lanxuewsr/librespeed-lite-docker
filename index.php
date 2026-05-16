<div id="testWrapper">
        <!-- 添加切换按钮 -->
        <div style="margin-bottom: 10px;">
            <label class="switch">
                <input type="checkbox" id="threadToggle" checked>
                <span class="slider round"></span>
            </label>
            <span style="margin-left: 10px;">多线程模式</span>
        </div>
        <!-- 原有的开始按钮 -->
        <div id="startStopBtn" onclick="startStop()"></div><br/>
</div> 

<style type="text/css">
        /* 原有的样式保持不变 */
        
        /* 添加开关按钮样式 */
        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
        }

        input:checked + .slider {
            background-color: #2196F3;
        }

        input:checked + .slider:before {
            transform: translateX(26px);
        }

        .slider.round {
            border-radius: 34px;
        }

        .slider.round:before {
            border-radius: 50%;
        }
</style> 